<?php

declare(strict_types=1);

namespace App\Data\Review;

use App\Enums\Review\ReviewSource;
use Carbon\CarbonImmutable;

/**
 * A visible review: its platform, its rating, and its text and date when the platform gives them.
 */
final readonly class ReviewData
{
    /**
     * Beyond this length, the carousel folds the text behind a « Lire la suite » button.
     */
    private const int LONG_BODY_LENGTH = 240;

    public function __construct(
        public ReviewSource $source,
        public string $authorName,
        public int $rating,
        public ?string $body,
        public ?CarbonImmutable $reviewedOn,
        public ?string $treatmentLabel,
    ) {}

    /**
     * Whether the text is long enough to be folded in the carousel.
     */
    public function hasLongBody(): bool
    {
        return $this->body !== null && mb_strlen($this->body) > self::LONG_BODY_LENGTH;
    }
}
