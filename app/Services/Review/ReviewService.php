<?php

declare(strict_types=1);

namespace App\Services\Review;

use App\Data\Review\ReviewData;
use App\Data\Review\ReviewSummaryData;
use App\Enums\Review\ReviewSource;
use App\Models\Review;
use App\Services\Typography\TypographyService;
use Illuminate\Contracts\Config\Repository;

class ReviewService
{
    public function __construct(
        private readonly TypographyService $typography,
        private readonly Repository $config,
    ) {}

    /**
     * The visible reviews of every platform, in their display order, their words untouched.
     *
     * @return list<ReviewData>
     */
    public function visibleReviews(): array
    {
        return Review::query()
            ->where('is_visible', true)
            ->orderBy('position')
            ->get(['source', 'author_name', 'rating', 'body', 'reviewed_on', 'treatment_label'])
            ->map(fn (Review $review): ReviewData => new ReviewData(
                source: $review->source,
                authorName: $review->author_name,
                rating: $review->rating,
                body: $review->body === null ? null : $this->typography->withFrenchSpacing($review->body),
                reviewedOn: $review->reviewed_on,
                treatmentLabel: $review->treatment_label,
            ))
            ->values()
            ->all();
    }

    /**
     * The given reviews that have a text, the only ones the carousel shows.
     *
     * @param  list<ReviewData>  $reviews
     * @return list<ReviewData>
     */
    public function writtenOf(array $reviews): array
    {
        return array_values(array_filter($reviews, fn (ReviewData $review): bool => $review->body !== null));
    }

    /**
     * The rating of each platform among the given reviews, ratings without text included, in the order of the platforms.
     *
     * @param  list<ReviewData>  $reviews
     * @return list<ReviewSummaryData>
     */
    public function summariesOf(array $reviews): array
    {
        $summaries = [];

        foreach (ReviewSource::cases() as $source) {
            $ratings = array_map(
                fn (ReviewData $review): int => $review->rating,
                array_filter($reviews, fn (ReviewData $review): bool => $review->source === $source),
            );

            if ($ratings === []) {
                continue;
            }

            $summaries[] = new ReviewSummaryData(
                source: $source,
                averageRating: array_sum($ratings) / count($ratings),
                count: count($ratings),
                profileUrl: $this->profileUrlOf($source),
            );
        }

        return $summaries;
    }

    /**
     * The page of the platform where every review of the institute can be read.
     */
    private function profileUrlOf(ReviewSource $source): string
    {
        return (string) $this->config->get(match ($source) {
            ReviewSource::Booksy => 'institute.booksy_profile_url',
            ReviewSource::Google => 'institute.google_profile_url',
        });
    }
}
