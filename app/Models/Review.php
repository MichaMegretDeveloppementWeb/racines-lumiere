<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Review\ReviewSource;
use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A customer review copied word for word from Booksy or Google.
 */
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source' => ReviewSource::class,
            'reviewed_on' => 'immutable_date',
            'is_visible' => 'boolean',
        ];
    }
}
