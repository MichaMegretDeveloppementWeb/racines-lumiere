<?php

declare(strict_types=1);

namespace App\Data\Institute;

/**
 * The company that publishes the site, with the identifiers the legal notice gives.
 */
final readonly class PublisherData
{
    public function __construct(
        public string $legalName,
        public string $legalForm,
        public string $shareCapital,
        public string $street,
        public string $postalCode,
        public string $city,
        public string $siret,
        public string $tradeRegister,
        public string $vatNumber,
        public string $publicationDirector,
    ) {}
}
