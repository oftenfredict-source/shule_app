<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default country (ISO 3166-1 alpha-2)
    |--------------------------------------------------------------------------
    */
    'default_country' => env('SCHOOL_DEFAULT_COUNTRY', 'TZ'),

    /*
    |--------------------------------------------------------------------------
    | External holiday API (Nager.Date)
    |--------------------------------------------------------------------------
    | Used when a country has no local catalog, or to refresh variable dates.
    */
    'api_enabled' => env('PUBLIC_HOLIDAYS_API_ENABLED', true),
    'api_cache_hours' => (int) env('PUBLIC_HOLIDAYS_API_CACHE_HOURS', 168),
    'api_urls' => [
        // v3: /PublicHolidays/{year}/{countryCode}
        'https://date.nager.at/api/v3/PublicHolidays/{year}/{country}',
        // v4: /Holidays/{countryCode}/{year}
        'https://nagerholidays.com/api/v4/Holidays/{country}/{year}',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported countries shown in school settings
    |--------------------------------------------------------------------------
    */
    'countries' => [
        'TZ' => 'Tanzania',
        'KE' => 'Kenya',
        'UG' => 'Uganda',
        'RW' => 'Rwanda',
        'BI' => 'Burundi',
        'MW' => 'Malawi',
        'ZM' => 'Zambia',
        'ZW' => 'Zimbabwe',
        'ZA' => 'South Africa',
        'NG' => 'Nigeria',
        'GH' => 'Ghana',
        'ET' => 'Ethiopia',
        'SS' => 'South Sudan',
        'CD' => 'DR Congo',
        'BW' => 'Botswana',
        'NA' => 'Namibia',
        'MZ' => 'Mozambique',
        'AO' => 'Angola',
        'CM' => 'Cameroon',
        'EG' => 'Egypt',
        'MA' => 'Morocco',
        'US' => 'United States',
        'GB' => 'United Kingdom',
        'AE' => 'United Arab Emirates',
        'IN' => 'India',
        'CN' => 'China',
    ],
];
