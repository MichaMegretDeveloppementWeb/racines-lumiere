<?php

declare(strict_types=1);

namespace App\Data\Review;

use App\Enums\Review\ReviewSource;

/**
 * The rating of one platform, on all of its visible reviews, and where to read them.
 */
final readonly class ReviewSummaryData
{
    public function __construct(
        public ReviewSource $source,
        public float $averageRating,
        public int $count,
        public string $profileUrl,
    ) {}

    /**
     * The average out of five, to one decimal with a French comma, and no trailing zero.
     */
    public function averageLabel(): string
    {
        return str_replace('.', ',', (string) round($this->averageRating, 1));
    }
}
