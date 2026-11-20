<?php

namespace App\Services;

use App\Models\School;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PublicHolidaysService
{
    /**
     * Resolve ISO country code for a school (defaults to TZ).
     */
    public static function countryCodeForSchool(?int $schoolID): string
    {
        $default = strtoupper((string) config('public_holidays.default_country', 'TZ'));

        if (!$schoolID) {
            return $default;
        }

        try {
            if (!Schema::hasColumn('schools', 'country_code')) {
                return $default;
            }
        } catch (\Throwable $e) {
            return $default;
        }

        $code = School::where('schoolID', $schoolID)->value('country_code');

        return self::normalizeCountryCode($code) ?: $default;
    }

    public static function countryName(?string $countryCode): string
    {
        $code = self::normalizeCountryCode($countryCode) ?: self::normalizeCountryCode(config('public_holidays.default_country', 'TZ'));
        $countries = config('public_holidays.countries', []);

        return $countries[$code] ?? $code;
    }

    public static function supportedCountries(): array
    {
        return config('public_holidays.countries', []);
    }

    /**
     * Public holidays for a school + year.
     *
     * @return array<int, array{name:string,date:Carbon,type:string,country_code:string}>
     */
    public static function getHolidaysForSchool(?int $schoolID, int $year): array
    {
        return self::getHolidaysForYear($year, self::countryCodeForSchool($schoolID));
    }

    /**
     * Public holidays for a country + year.
     * Prefers local catalogs (offline-safe), then Nager.Date API when enabled.
     *
     * @return array<int, array{name:string,date:Carbon,type:string,country_code:string}>
     */
    public static function getHolidaysForYear(int $year, ?string $countryCode = null): array
    {
        $code = self::normalizeCountryCode($countryCode)
            ?: self::normalizeCountryCode(config('public_holidays.default_country', 'TZ'));

        $local = self::localHolidaysForYear($year, $code);
        if (!empty($local)) {
            return $local;
        }

        $remote = self::fetchRemoteHolidays($year, $code);
        if (!empty($remote)) {
            return $remote;
        }

        // Last resort: still show common shared observances so calendars are not empty.
        return self::genericHolidaysForYear($year, $code);
    }

    private static function normalizeCountryCode(?string $code): ?string
    {
        $code = strtoupper(trim((string) $code));
        if ($code === '' || strlen($code) !== 2 || !ctype_alpha($code)) {
            return null;
        }

        return $code;
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string,country_code:string}>
     */
    private static function localHolidaysForYear(int $year, string $code): array
    {
        $holidays = match ($code) {
            'TZ' => self::tanzaniaHolidays($year),
            'KE' => self::kenyaHolidays($year),
            'UG' => self::ugandaHolidays($year),
            'RW' => self::rwandaHolidays($year),
            'BI' => self::burundiHolidays($year),
            default => [],
        };

        return self::finalize($holidays, $code);
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string}>
     */
    private static function tanzaniaHolidays(int $year): array
    {
        $easter = self::calculateEaster($year);
        $holidays = [
            ['name' => "New Year's Day", 'date' => Carbon::create($year, 1, 1)],
            ['name' => 'Zanzibar Revolution Day', 'date' => Carbon::create($year, 1, 12)],
            ['name' => 'Karume Day', 'date' => Carbon::create($year, 4, 7)],
            ['name' => 'Good Friday', 'date' => $easter->copy()->subDays(2)],
            ['name' => 'Easter Monday', 'date' => $easter->copy()->addDay()],
            ['name' => 'Union Day', 'date' => Carbon::create($year, 4, 26)],
            ['name' => 'Labour Day', 'date' => Carbon::create($year, 5, 1)],
            ['name' => "Saba Saba Day (Peasants' Day)", 'date' => Carbon::create($year, 7, 7)],
            ['name' => "Nane Nane Day (Farmers' Day)", 'date' => Carbon::create($year, 8, 8)],
            ['name' => 'Nyerere Day', 'date' => Carbon::create($year, 10, 14)],
            ['name' => 'Independence Day (Uhuru Day)', 'date' => Carbon::create($year, 12, 9)],
            ['name' => 'Christmas Day', 'date' => Carbon::create($year, 12, 25)],
            ['name' => 'Boxing Day', 'date' => Carbon::create($year, 12, 26)],
        ];

        return array_merge($holidays, self::islamicHolidaySet($year));
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string}>
     */
    private static function kenyaHolidays(int $year): array
    {
        $easter = self::calculateEaster($year);
        $holidays = [
            ['name' => "New Year's Day", 'date' => Carbon::create($year, 1, 1)],
            ['name' => 'Good Friday', 'date' => $easter->copy()->subDays(2)],
            ['name' => 'Easter Monday', 'date' => $easter->copy()->addDay()],
            ['name' => 'Labour Day', 'date' => Carbon::create($year, 5, 1)],
            ['name' => 'Madaraka Day', 'date' => Carbon::create($year, 6, 1)],
            ['name' => 'Huduma Day', 'date' => Carbon::create($year, 10, 10)],
            ['name' => 'Mashujaa Day', 'date' => Carbon::create($year, 10, 20)],
            ['name' => 'Jamhuri Day', 'date' => Carbon::create($year, 12, 12)],
            ['name' => 'Christmas Day', 'date' => Carbon::create($year, 12, 25)],
            ['name' => 'Boxing Day', 'date' => Carbon::create($year, 12, 26)],
        ];

        return array_merge($holidays, self::islamicHolidaySet($year, false));
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string}>
     */
    private static function ugandaHolidays(int $year): array
    {
        $easter = self::calculateEaster($year);
        $holidays = [
            ['name' => "New Year's Day", 'date' => Carbon::create($year, 1, 1)],
            ['name' => 'Liberation Day', 'date' => Carbon::create($year, 1, 26)],
            ['name' => "International Women's Day", 'date' => Carbon::create($year, 3, 8)],
            ['name' => 'Good Friday', 'date' => $easter->copy()->subDays(2)],
            ['name' => 'Easter Monday', 'date' => $easter->copy()->addDay()],
            ['name' => 'Labour Day', 'date' => Carbon::create($year, 5, 1)],
            ['name' => 'Martyrs\' Day', 'date' => Carbon::create($year, 6, 3)],
            ['name' => 'National Heroes\' Day', 'date' => Carbon::create($year, 6, 9)],
            ['name' => 'Independence Day', 'date' => Carbon::create($year, 10, 9)],
            ['name' => 'Christmas Day', 'date' => Carbon::create($year, 12, 25)],
            ['name' => 'Boxing Day', 'date' => Carbon::create($year, 12, 26)],
        ];

        return array_merge($holidays, self::islamicHolidaySet($year, false));
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string}>
     */
    private static function rwandaHolidays(int $year): array
    {
        $easter = self::calculateEaster($year);

        return [
            ['name' => "New Year's Day", 'date' => Carbon::create($year, 1, 1)],
            ['name' => 'National Heroes\' Day', 'date' => Carbon::create($year, 2, 1)],
            ['name' => 'Tutsi Genocide Memorial Day', 'date' => Carbon::create($year, 4, 7)],
            ['name' => 'Good Friday', 'date' => $easter->copy()->subDays(2)],
            ['name' => 'Easter Monday', 'date' => $easter->copy()->addDay()],
            ['name' => 'Labour Day', 'date' => Carbon::create($year, 5, 1)],
            ['name' => 'Independence Day', 'date' => Carbon::create($year, 7, 1)],
            ['name' => 'Liberation Day', 'date' => Carbon::create($year, 7, 4)],
            ['name' => 'Umuganura Day', 'date' => Carbon::create($year, 8, 1)],
            ['name' => 'Christmas Day', 'date' => Carbon::create($year, 12, 25)],
            ['name' => 'Boxing Day', 'date' => Carbon::create($year, 12, 26)],
        ];
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string}>
     */
    private static function burundiHolidays(int $year): array
    {
        $easter = self::calculateEaster($year);

        return [
            ['name' => "New Year's Day", 'date' => Carbon::create($year, 1, 1)],
            ['name' => 'Unity Day', 'date' => Carbon::create($year, 2, 5)],
            ['name' => 'Ntaryamira Day', 'date' => Carbon::create($year, 4, 6)],
            ['name' => 'Good Friday', 'date' => $easter->copy()->subDays(2)],
            ['name' => 'Labour Day', 'date' => Carbon::create($year, 5, 1)],
            ['name' => 'Ascension Day', 'date' => $easter->copy()->addDays(39)],
            ['name' => 'Independence Day', 'date' => Carbon::create($year, 7, 1)],
            ['name' => 'Assumption Day', 'date' => Carbon::create($year, 8, 15)],
            ['name' => 'Rwagasore Day', 'date' => Carbon::create($year, 10, 13)],
            ['name' => 'Ndadaye Day', 'date' => Carbon::create($year, 10, 21)],
            ['name' => 'All Saints\' Day', 'date' => Carbon::create($year, 11, 1)],
            ['name' => 'Christmas Day', 'date' => Carbon::create($year, 12, 25)],
        ];
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string}>
     */
    private static function genericHolidaysForYear(int $year, string $code): array
    {
        $easter = self::calculateEaster($year);
        $holidays = [
            ['name' => "New Year's Day", 'date' => Carbon::create($year, 1, 1)],
            ['name' => 'Good Friday', 'date' => $easter->copy()->subDays(2)],
            ['name' => 'Labour Day', 'date' => Carbon::create($year, 5, 1)],
            ['name' => 'Christmas Day', 'date' => Carbon::create($year, 12, 25)],
        ];

        return self::finalize($holidays, $code);
    }

    /**
     * @return array<int, array{name:string,date:Carbon}>
     */
    private static function islamicHolidaySet(int $year, bool $includeMaulid = true): array
    {
        $set = [];

        $eidAlFitr = self::approximateEidAlFitr($year);
        if ($eidAlFitr) {
            $set[] = ['name' => 'Eid al-Fitr', 'date' => $eidAlFitr];
        }

        $eidAlAdha = self::approximateEidAlAdha($year);
        if ($eidAlAdha) {
            $set[] = ['name' => 'Eid al-Adha', 'date' => $eidAlAdha];
        }

        if ($includeMaulid) {
            $maulid = self::approximateMaulid($year);
            if ($maulid) {
                $set[] = ['name' => 'Maulid Day', 'date' => $maulid];
            }
        }

        return $set;
    }

    /**
     * @param  array<int, array{name:string,date:Carbon}>  $holidays
     * @return array<int, array{name:string,date:Carbon,type:string,country_code:string}>
     */
    private static function finalize(array $holidays, string $code): array
    {
        $normalized = [];
        foreach ($holidays as $holiday) {
            if (empty($holiday['name']) || empty($holiday['date'])) {
                continue;
            }
            $normalized[] = [
                'name' => $holiday['name'],
                'date' => $holiday['date'] instanceof Carbon
                    ? $holiday['date']->copy()->startOfDay()
                    : Carbon::parse($holiday['date'])->startOfDay(),
                'type' => $holiday['type'] ?? 'Public Holiday',
                'country_code' => $code,
            ];
        }

        usort($normalized, fn ($a, $b) => $a['date']->timestamp <=> $b['date']->timestamp);

        return $normalized;
    }

    /**
     * @return array<int, array{name:string,date:Carbon,type:string,country_code:string}>
     */
    private static function fetchRemoteHolidays(int $year, string $code): array
    {
        if (!config('public_holidays.api_enabled', true)) {
            return [];
        }

        $cacheHours = max(1, (int) config('public_holidays.api_cache_hours', 168));
        $cacheKey = "public_holidays:{$code}:{$year}";

        try {
            $rows = Cache::remember($cacheKey, now()->addHours($cacheHours), function () use ($year, $code) {
                return self::requestRemoteHolidays($year, $code);
            });
        } catch (\Throwable $e) {
            Log::warning('Public holidays cache/API failed', [
                'country' => $code,
                'year' => $year,
                'error' => $e->getMessage(),
            ]);
            $rows = self::requestRemoteHolidays($year, $code);
        }

        if (empty($rows) || !is_array($rows)) {
            return [];
        }

        $holidays = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $date = $row['date'] ?? null;
            $name = $row['name'] ?? ($row['localName'] ?? null);
            if (!$date || !$name) {
                continue;
            }

            $types = $row['types'] ?? $row['holidayTypes'] ?? ['Public'];
            if (is_array($types) && !empty($types) && !in_array('Public', $types, true)) {
                continue;
            }

            if (array_key_exists('nationalHoliday', $row) && $row['nationalHoliday'] === false) {
                continue;
            }

            $holidays[] = [
                'name' => (string) $name,
                'date' => Carbon::parse($date)->startOfDay(),
            ];
        }

        return self::finalize($holidays, $code);
    }

    private static function requestRemoteHolidays(int $year, string $code): array
    {
        $templates = config('public_holidays.api_urls', []);
        foreach ($templates as $template) {
            $url = str_replace(
                ['{year}', '{country}'],
                [(string) $year, $code],
                (string) $template
            );

            try {
                $response = Http::timeout(4)
                    ->acceptJson()
                    ->get($url);

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json)) {
                        return $json;
                    }
                }
            } catch (\Throwable $e) {
                Log::info('Public holidays API attempt failed', [
                    'url' => $url,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [];
    }

    private static function calculateEaster(int $year): Carbon
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv(($b + 8), 25);
        $g = intdiv(($b - $f + 1), 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv(($a + 11 * $h + 22 * $l), 451);
        $month = intdiv(($h + $l - 7 * $m + 114), 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($year, $month, $day)->startOfDay();
    }

    private static function approximateEidAlFitr(int $year): ?Carbon
    {
        $baseDate = Carbon::create($year, 4, 1)->startOfDay();
        $yearOffset = ($year - 2025) * 11;

        return $baseDate->copy()->subDays($yearOffset % 30);
    }

    private static function approximateEidAlAdha(int $year): ?Carbon
    {
        $eidFitr = self::approximateEidAlFitr($year);

        return $eidFitr?->copy()->addDays(70);
    }

    private static function approximateMaulid(int $year): ?Carbon
    {
        $baseDate = Carbon::create($year, 9, 15)->startOfDay();
        $yearOffset = ($year - 2025) * 11;

        return $baseDate->copy()->subDays($yearOffset % 30);
    }
}
