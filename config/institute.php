<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Opening State
    |--------------------------------------------------------------------------
    |
    | Whether the institute has opened its doors. It switches the texts that
    | differ before and after the opening, and it is the only value here read
    | from the environment.
    |
    */

    'is_open' => (bool) env('INSTITUTE_OPEN', false),

    'opening_date' => '2026-11-03',

    /*
    |--------------------------------------------------------------------------
    | Booking
    |--------------------------------------------------------------------------
    |
    | Every booking happens on Booksy. The Booksy profile and the Google Maps
    | listing carry the reviews, and the gift cards link stays null while no
    | direct link is known.
    |
    */

    'booking_url' => 'https://racines-lumiere-rituels.booksy.com/a/',

    'booksy_profile_url' => 'https://booksy.com/fr-fr/67263_racines-lumiere_instituts-de-beaute_121598_veigy-foncenex',

    'google_profile_url' => 'https://maps.google.com/?cid=15194068256280987005',

    'gift_cards_url' => null,

    /*
    |--------------------------------------------------------------------------
    | Launch Offer
    |--------------------------------------------------------------------------
    |
    | Shown before the opening only, and only once its discount is known.
    |
    */

    'launch_offer' => [
        'discount' => null,
        'conditions' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact
    |--------------------------------------------------------------------------
    */

    'contact' => [
        'email' => 'contact@racines-lumiere.fr',
        'form_recipient' => 'contact@racines-lumiere.fr',
        'phone' => '04 80 95 85 09',
        'instagram_url' => 'https://www.instagram.com/racinesetlumiere.sciez/',
    ],

    /*
    |--------------------------------------------------------------------------
    | Location And Opening Hours
    |--------------------------------------------------------------------------
    */

    'address' => [
        'street' => '205 avenue des Charmes',
        'postal_code' => '74140',
        'city' => 'Sciez',
        'access_note' => "Derrière le Leclerc, à l'entrée de la nouvelle résidence « Rive Sud ».",
    ],

    'opening_hours' => [
        'days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
        'opens' => '09:00',
        'closes' => '19:00',
    ],

    'geo' => [
        'latitude' => 46.330093,
        'longitude' => 6.375758,
    ],

    /*
    |--------------------------------------------------------------------------
    | Publisher
    |--------------------------------------------------------------------------
    |
    | The company that runs the institute and publishes the site, as the legal
    | notice writes it. The structured data reads its numbers without spaces.
    |
    */

    'publisher' => [
        'legal_name' => 'Maison Racines & Lumière',
        'legal_form' => 'SARL',
        'share_capital' => "2\u{202F}000\u{00A0}€",
        'head_office' => [
            'street' => '205 avenue des Charmes',
            'postal_code' => '74140',
            'city' => 'Sciez',
        ],
        'siret' => '852 797 414 00038',
        'trade_register' => 'RCS Thonon-les-Bains 852 797 414',
        'vat_number' => 'FR 85 852 797 414',
        'publication_director' => 'Aurore Pillonetto et Lorie Morgenstern, cogérantes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Treatment Menu Brochure
    |--------------------------------------------------------------------------
    |
    | Public path of the downloadable treatment menu, null while it is missing.
    |
    */

    'brochure_path' => 'documents/carte-des-rituels-racines-et-lumiere.pdf',

];
