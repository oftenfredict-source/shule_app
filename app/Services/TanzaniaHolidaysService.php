<?php

namespace App\Services;

/**
 * Backward-compatible wrapper. Prefer PublicHolidaysService for country-aware holidays.
 */
class TanzaniaHolidaysService
{
    /**
     * Get Tanzania public holidays for a given year.
     */
    public static function getHolidaysForYear($year)
    {
        return PublicHolidaysService::getHolidaysForYear((int) $year, 'TZ');
    }
}
