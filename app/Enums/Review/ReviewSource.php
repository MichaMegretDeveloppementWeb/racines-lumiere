<?php

declare(strict_types=1);

namespace App\Enums\Review;

/**
 * The platform a review was copied from.
 */
enum ReviewSource: string
{
    case Booksy = 'booksy';
    case Google = 'google';

    /**
     * The name of the platform, as the site writes it.
     */
    public function label(): string
    {
        return match ($this) {
            self::Booksy => 'Booksy',
            self::Google => 'Google',
        };
    }
}
