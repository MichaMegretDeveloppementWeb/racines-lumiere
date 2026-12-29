<?php

declare(strict_types=1);

use App\Models\Review;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

it('renders the main home in both opening states', function (bool $isOpen): void {
    config(['institute.is_open' => $isOpen]);

    $response = $this->get(route('home'))
        ->assertOk()
        ->assertViewIs('web.home.index')
        ->assertSee('<main id="content"', false)
        ->assertSee('href="mailto:'.config('institute.contact.email').'"', false)
        ->assertSeeTextInOrder([
            "Votre rituel n'est pas écrit,",
            'nous le créons avec vous.',
            'maison de soin holistique à Sciez.',
            'Nos soins',
            'Une adresse confidentielle',
            'Ce que vous en dites',
            'Avant votre rituel',
            'Offrir un rituel',
            'Nous trouver',
        ]);

    if ($isOpen) {
        $response->assertSeeText('Réserver mon rituel')
            ->assertSeeText('Sur rendez-vous, du lundi au samedi')
            ->assertSeeTextInOrder([
                'Notre Maison du Mieux-Être a enfin ouvert ses portes',
                'Racines & Lumière a ouvert ses portes à Sciez ce mardi 3 novembre 2026',
                'Réservez votre rituel au plus vite',
            ])
            ->assertDontSeeText('Prochainement')
            ->assertDontSeeText('Réserver dès maintenant')
            ->assertDontSeeText('Ouverture le mardi 3 novembre');
    } else {
        $response->assertSeeText("Prochainement, l'ouverture de notre Maison du Mieux-Être", false)
            ->assertSeeText('Réserver dès maintenant')
            ->assertSeeText('Ouverture le mardi 3 novembre')
            ->assertDontSeeText('a enfin ouvert ses portes')
            ->assertDontSeeText('Réservez votre rituel au plus vite')
            ->assertDontSeeText('Réserver mon rituel');
    }
})->with(['before the opening' => false, 'after the opening' => true]);

it('renders the featured categories and visible reviews from the database', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Nos rituels corps', 'Nos rituels visage', 'Nos rituels complets Corps &amp; Visage', 'Nos traitements visage', 'Nos singuliers'], false)
        ->assertDontSee('Les suppléments d&#039;Âme', false)
        ->assertSee(route('treatments').'#rituels-corps', false)
        ->assertSeeText('Sampaio')
        ->assertSee('href="#reviews-title"', false)
        ->assertSeeTextInOrder(['22 avis Booksy', '9 avis Google']);
});

it('rates each platform on its own, in the hero and above the reviews', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeTextInOrder(['5/5 sur Booksy (22 avis)', '5/5 sur Google (9 avis)', 'Ce que vous en dites', '5/5', '22 avis Booksy', '5/5', '9 avis Google']);
});

it('names the platform of each review, and dates the Booksy ones only', function (): void {
    Review::query()->update(['is_visible' => false]);
    Review::factory()->create(['author_name' => 'Dated', 'treatment_label' => 'Kobido', 'reviewed_on' => '2026-12-18', 'position' => 10]);
    Review::factory()->google()->create(['author_name' => 'Undated', 'position' => 20]);

    $html = $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Dated', 'Avis Booksy', '· Kobido', '· <time datetime="2026-12-18">18 décembre 2026</time>', 'Undated', 'Avis Google'], false)
        ->getContent();

    // Three copies of the dated review in the endless carousel, and none of the undated one.
    expect(substr_count($html, '· <time datetime='))->toBe(3);
});

it('counts a rating given without text, but leaves it out of the carousel', function (): void {
    Review::query()->update(['is_visible' => false]);
    Review::factory()->create(['author_name' => 'Written', 'position' => 10]);
    Review::factory()->create(['author_name' => 'Silent', 'body' => null, 'position' => 20]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('2 avis Booksy')
        ->assertSeeText('Written')
        ->assertDontSeeText('Silent')
        ->assertDontSee('data-review-clone', false);
});

it('keeps the ratings and leaves the carousel out when no review has a text', function (): void {
    Review::query()->update(['body' => null]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('22 avis Booksy')
        ->assertDontSee('id="review-track"', false)
        ->assertDontSee('reviewCarousel', false);
});

it('folds only a long review behind a button', function (): void {
    Review::query()->update(['is_visible' => false]);
    Review::factory()->create(['author_name' => 'Long', 'body' => str_repeat('Un soin rare. ', 20), 'position' => 10]);
    Review::factory()->create(['author_name' => 'Short', 'body' => 'Parfait.', 'position' => 20]);

    $html = $this->get(route('home'))
        ->assertOk()
        ->assertSee('class="rl-review-more" :aria-expanded="isExpanded"', false)
        ->assertSee(', avis de Long', false)
        ->assertDontSee(', avis de Short', false)
        ->getContent();

    // One folded review, in each of the three copies of the endless carousel.
    expect(substr_count($html, 'x-data="{ isExpanded: false }"'))->toBe(3);
});

it('presents the featured categories as aligned arches, each with its photo and its anchor', function (): void {
    $slugs = ['rituels-corps', 'rituel-visage-et-ame', 'rituels-complets', 'traitements-visage', 'singuliers'];
    $expected = [];
    foreach ($slugs as $slug) {
        $expected[] = 'href="'.route('treatments').'#'.$slug.'"';
        $expected[] = 'src="'.asset("images/treatments/{$slug}-320w.jpg").'?v=';
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('class="rl-arches"', false)
        ->assertSeeInOrder($expected, false);
});

it('leaves the review section out when no review is visible', function (): void {
    Review::query()->update(['is_visible' => false]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSeeText('Ce que vous en dites')
        ->assertDontSeeText('avis Booksy')
        ->assertDontSeeText('avis Google')
        ->assertDontSee('href="#reviews-title"', false);
});

it('provides accessible carousel controls while rendering every visible review', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('aria-label="Avis précédents"', false)
        ->assertSee('aria-label="Avis suivants"', false)
        ->assertSee('aria-controls="review-track"', false)
        ->assertSee('aria-live="polite"', false)
        ->assertSee('data-review-clone aria-hidden="true" inert', false)
        ->assertSeeText('Sampaio')
        ->assertSeeText('22 avis Booksy');
});

it('omits carousel controls when there is only one visible review', function (): void {
    Review::query()->update(['is_visible' => false]);
    Review::factory()->create(['is_visible' => true]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('1 avis Booksy')
        ->assertDontSeeText('avis Google')
        ->assertSee('id="review-track"', false)
        ->assertDontSee('data-review-clone', false)
        ->assertDontSee('aria-controls="review-track"', false);
});

it('uses the configured destinations for booking, gifts and reviews', function (): void {
    config([
        'institute.booking_url' => 'https://booksy.com/reservation',
        'institute.gift_cards_url' => 'https://booksy.com/cartes-cadeaux',
        'institute.booksy_profile_url' => 'https://booksy.com/avis',
        'institute.google_profile_url' => 'https://maps.google.com/avis',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="https://booksy.com/reservation" target="_blank" rel="noopener"', false)
        ->assertSee('href="https://booksy.com/cartes-cadeaux" target="_blank" rel="noopener"', false)
        ->assertSee('href="https://booksy.com/avis" target="_blank" rel="noopener"', false)
        ->assertSee('href="https://maps.google.com/avis" target="_blank" rel="noopener"', false);
});

it('hides the launch offer until its discount is known', function (): void {
    $this->get(route('home'))->assertOk()->assertDontSeeText('Offre de lancement');
});

it('shows a configured launch offer only before the opening', function (bool $isOpen): void {
    config([
        'institute.is_open' => $isOpen,
        'institute.launch_offer' => ['discount' => '15 %', 'conditions' => 'Valable sur tous les rituels.'],
    ]);

    $response = $this->get(route('home'))->assertOk();

    if ($isOpen) {
        $response->assertDontSeeText('Offre de lancement')->assertDontSeeText('15 %');
    } else {
        $response->assertSeeText('Offre de lancement')
            ->assertSeeText('15 %')
            ->assertSeeText('Valable sur tous les rituels.');
    }
})->with(['before the opening' => false, 'after the opening' => true]);

it('renders the main home in three queries', function (): void {
    // Trusted circle presence, featured categories and visible reviews are loaded once.
    expect(queryCount(fn () => $this->get(route('home'))->assertOk()))->toBe(3);
});
