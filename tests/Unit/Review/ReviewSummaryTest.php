<?php

declare(strict_types=1);

use App\Data\Review\ReviewData;
use App\Data\Review\ReviewSummaryData;
use App\Enums\Review\ReviewSource;
use App\Services\Review\ReviewService;
use App\Services\Typography\TypographyService;
use Carbon\CarbonImmutable;
use Illuminate\Config\Repository;

/**
 * A review of the given platform and rating, with a text or without one.
 */
function reviewRated(ReviewSource $source, int $rating, ?string $body = 'Un moment rare.'): ReviewData
{
    return new ReviewData(
        source: $source,
        authorName: 'Client',
        rating: $rating,
        body: $body,
        reviewedOn: $source === ReviewSource::Booksy ? CarbonImmutable::parse('2026-04-02') : null,
        treatmentLabel: null,
    );
}

/**
 * The service, reading the profile addresses of the platforms from the given configuration.
 */
function reviewService(): ReviewService
{
    return new ReviewService(new TypographyService, new Repository(['institute' => [
        'booksy_profile_url' => 'https://booksy.example/avis',
        'google_profile_url' => 'https://maps.example/avis',
    ]]));
}

it('sums up each platform as its average rating and its number of reviews', function (array $ratings, string $averageLabel, int $count): void {
    $reviews = array_map(fn (int $rating): ReviewData => reviewRated(ReviewSource::Booksy, $rating), $ratings);

    [$summary] = reviewService()->summariesOf($reviews);

    expect($summary->averageLabel())->toBe($averageLabel)
        ->and($summary->count)->toBe($count);
})->with([
    'all at five' => [[5, 5, 5, 5, 5, 5], '5', 6],
    'rounded to one decimal, French comma' => [[5, 5, 4], '4,7', 3],
    'a single review' => [[4], '4', 1],
]);

it('keeps the platforms apart, in their order, each with its own page', function (): void {
    $summaries = reviewService()->summariesOf([
        reviewRated(ReviewSource::Google, 4),
        reviewRated(ReviewSource::Booksy, 5),
        reviewRated(ReviewSource::Google, 5),
    ]);

    expect(array_map(fn (ReviewSummaryData $summary): array => [
        $summary->source, $summary->averageLabel(), $summary->count, $summary->profileUrl,
    ], $summaries))->toBe([
        [ReviewSource::Booksy, '5', 1, 'https://booksy.example/avis'],
        [ReviewSource::Google, '4,5', 2, 'https://maps.example/avis'],
    ]);
});

it('counts a rating given without text in the rating of its platform', function (): void {
    [$summary] = reviewService()->summariesOf([
        reviewRated(ReviewSource::Booksy, 5),
        reviewRated(ReviewSource::Booksy, 3, body: null),
    ]);

    expect($summary->averageLabel())->toBe('4')->and($summary->count)->toBe(2);
});

it('has nothing to sum up without reviews', function (): void {
    expect(reviewService()->summariesOf([]))->toBe([]);
});

it('keeps for the carousel only the reviews that have a text, in their order', function (): void {
    $written = reviewRated(ReviewSource::Google, 5);
    $later = reviewRated(ReviewSource::Booksy, 4);

    expect(reviewService()->writtenOf([$written, reviewRated(ReviewSource::Booksy, 5, body: null), $later]))
        ->toBe([$written, $later]);
});

it('folds a text only beyond its length limit', function (?string $body, bool $isLong): void {
    expect(reviewRated(ReviewSource::Booksy, 5, $body)->hasLongBody())->toBe($isLong);
})->with([
    'at the limit' => [str_repeat('é', 240), false],
    'one character beyond' => [str_repeat('é', 241), true],
    'no text' => [null, false],
]);
