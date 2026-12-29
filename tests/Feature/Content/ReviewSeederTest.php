<?php

declare(strict_types=1);

use App\Enums\Review\ReviewSource;
use App\Models\Review;
use Database\Seeders\Content\ReviewSeeder;

/**
 * Synthetic review rows, as the seeder receives them.
 *
 * @return list<array<string, mixed>>
 */
function syntheticReviews(string $prefix, int $count): array
{
    return array_map(fn (int $index): array => [
        'slug' => "{$prefix}-review-{$index}",
        'source' => 'booksy',
        'author_name' => "Author {$index}",
        'rating' => 5,
        'body' => 'A review.',
        'reviewed_on' => '2026-04-02',
        'treatment_label' => null,
        'position' => $index * 10,
        'is_visible' => true,
    ], range(1, $count));
}

it('seeds the Booksy and Google reviews of annex E, from the most recent', function (): void {
    $this->seed(ReviewSeeder::class);

    $countOf = fn (ReviewSource $source): int => Review::query()->where('source', $source)->count();
    $sampaio = Review::query()->where('slug', 'sampaio-2026-04-02')->firstOrFail();

    expect($countOf(ReviewSource::Booksy))->toBe(22)
        ->and($countOf(ReviewSource::Google))->toBe(9)
        ->and(Review::query()->orderBy('position')->limit(4)->pluck('slug')->all())
        ->toBe(['zoee-2026-12-18', 'dole-2026-12-18', 'edon-2026-12-16', 'google-myriam-m'])
        ->and(Review::query()->orderByDesc('position')->value('slug'))->toBe('zoee-2025-12-01')
        ->and(Review::query()->where('rating', '<>', 5)->exists())->toBeFalse()
        ->and(Review::query()->whereNull('body')->orderBy('position')->pluck('slug')->all())->toBe(['ducrot-2026-12-11', 'google-marc-m'])
        ->and(Review::query()->where('source', ReviewSource::Google)->whereNotNull('reviewed_on')->exists())->toBeFalse()
        ->and(Review::query()->where('source', ReviewSource::Booksy)->whereNull('reviewed_on')->exists())->toBeFalse()
        ->and(Review::query()->where('body', 'like', '%…')->exists())->toBeFalse()
        ->and($sampaio->reviewed_on->toDateString())->toBe('2026-04-02')
        ->and($sampaio->treatment_label)->toBe('Rituel Aura Botanica')
        ->and($sampaio->body)->toEndWith("l'accompagnement, l'écoute et le professionnalisme");
});

it('replays the reviews without duplicates and restores altered values', function (): void {
    $this->seed(ReviewSeeder::class);
    Review::query()->where('slug', 'david-2025-12-01')->update(['author_name' => 'Altered']);

    $this->seed(ReviewSeeder::class);

    expect(Review::query()->count())->toBe(31)
        ->and(Review::query()->where('slug', 'david-2025-12-01')->value('author_name'))->toBe('David');
});

it('writes the reviews in one query, whatever their number', function (): void {
    $seeder = new ReviewSeeder;

    $forTen = queryCount(fn () => $seeder->writeReviews(syntheticReviews('small', 10)));
    $forHundred = queryCount(fn () => $seeder->writeReviews(syntheticReviews('large', 100)));

    expect($forTen)->toBe(1)->and($forHundred)->toBe($forTen);
});

it('writes the same review columns as an ordinary save', function (): void {
    [$row] = syntheticReviews('upserted', 1);
    (new ReviewSeeder)->writeReviews([$row]);

    $saved = (new Review)->forceFill(array_merge($row, ['slug' => 'saved-review']));
    $saved->save();

    expect(rowColumns('reviews', Review::query()->where('slug', 'upserted-review-1')->value('id')))
        ->toBe(rowColumns('reviews', $saved->id));
});
