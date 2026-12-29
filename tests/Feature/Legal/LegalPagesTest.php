<?php

declare(strict_types=1);

it('renders each legal document with its navigation and linked structured data', function (string $route, string $title): void {
    $response = $this->get(route($route))->assertOk()
        ->assertSee('<h1>'.$title.'</h1>', false)
        ->assertSee('aria-label="Fil d’Ariane"', false)
        ->assertSee('<li aria-current="page">'.$title.'</li>', false)
        ->assertDontSee('Cette page est en préparation.');

    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $response->getContent(), $script);
    $graph = json_decode($script[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    $page = collect($graph)->firstWhere('@type', 'WebPage');
    $breadcrumb = collect($graph)->firstWhere('@type', 'BreadcrumbList');

    expect($page['breadcrumb']['@id'])->toBe($breadcrumb['@id'])
        ->and($breadcrumb['itemListElement'][1]['name'])->toBe($title);
})->with([
    ['legal.notice', 'Mentions légales'],
    ['legal.privacy', 'Politique de confidentialité'],
]);

it('names the publishing company, its registration and its director from the configuration', function (): void {
    config(['institute.publisher' => [
        'legal_name' => 'Société Exemple',
        'legal_form' => 'SAS',
        'share_capital' => '1 000 €',
        'head_office' => ['street' => '1 rue des Exemples', 'postal_code' => '00000', 'city' => 'Exempleville'],
        'siret' => '000 000 000 00001',
        'trade_register' => 'RCS Exempleville 000 000 000',
        'vat_number' => 'FR 00 000 000 000',
        'publication_director' => 'Camille Exemple, présidente',
    ]]);

    $this->get(route('legal.notice'))->assertOk()
        ->assertSee('<dt>Dénomination sociale</dt><dd>Société Exemple</dd>', false)
        ->assertSee('<dt>Forme juridique et capital</dt><dd>SAS au capital de 1 000 €</dd>', false)
        ->assertSee('<dt>Siège social</dt><dd>1 rue des Exemples<br>00000 Exempleville</dd>', false)
        ->assertSee('<dt>SIRET</dt><dd>000 000 000 00001</dd>', false)
        ->assertSee('<dt>Immatriculation</dt><dd>RCS Exempleville 000 000 000</dd>', false)
        ->assertSee('<dt>Numéro de TVA intracommunautaire</dt><dd>FR 00 000 000 000</dd>', false)
        ->assertSee('<dt>Direction de la publication</dt><dd>Camille Exemple, présidente</dd>', false)
        ->assertDontSee('À compléter');
});

it('names the host and leaves the consumer mediator to be completed', function (): void {
    $this->get(route('legal.notice'))->assertOk()
        ->assertSee('Hostinger International Ltd')->assertSee('6023 Larnaca, Chypre')
        ->assertSee('médiateur désigné par l’institut : à compléter')->assertSee(config('institute.contact.email'));
});

it('gives the line of the institute in the legal notice', function (): void {
    $this->get(route('legal.notice'))->assertOk()
        ->assertSee('<dt>Téléphone</dt><dd>04 80 95 85 09</dd>', false);
});

it('names the company responsible for the messages, from the configuration', function (): void {
    config([
        'institute.publisher.legal_name' => 'Société Exemple',
        'institute.publisher.legal_form' => 'SAS',
        'institute.publisher.head_office' => ['street' => '1 rue des Exemples', 'postal_code' => '00000', 'city' => 'Exempleville'],
    ]);

    $this->get(route('legal.privacy'))->assertOk()
        ->assertSee('Le responsable du traitement est Société Exemple, SAS dont le siège est situé au 1 rue des Exemples, 00000 Exempleville.')
        ->assertDontSee('Identité juridique et siège du responsable du traitement');
});

it('describes the contact data flow and uses the configured public contact and session lifetime', function (): void {
    config(['institute.contact.email' => 'privacy@example.com', 'session.lifetime' => 45]);

    $this->get(route('legal.privacy'))->assertOk()
        ->assertSee('téléphone est facultatif')->assertSee('votre consentement')
        ->assertSee('n’est pas enregistré dans la base de données du site')
        ->assertSee('Durée de conservation des échanges')->assertSee('une heure')
        ->assertSee('45 minutes')->assertSee('privacy@example.com')
        ->assertSee('https://www.cnil.fr/fr/adresser-une-plainte', false);
});
