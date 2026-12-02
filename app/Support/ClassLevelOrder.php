<?php

namespace App\Support;

/**
 * Orders class names by level and decides which levels a school type offers.
 *
 *  - Primary:   STANDARD 1 .. STANDARD 7 (digits or words, e.g. "Standard Seven", "STANDARD7")
 *  - O-Level:   FORM ONE .. FORM FOUR    (digits or words, e.g. "FORM 1", "FORM FOUR")
 *  - A-Level:   also FORM FIVE and FORM SIX, only when the school has A-Level
 */
final class ClassLevelOrder
{
    private const WORDS = [
        'one' => 1, 'two' => 2, 'three' => 3, 'four' => 4, 'five' => 5, 'six' => 6, 'seven' => 7,
    ];

    public static function isPrimary(?string $schoolType): bool
    {
        return strcasecmp((string) $schoolType, 'Primary') === 0;
    }

    /**
     * Level number (1..n) for a class name in this school type, or null if it is not a school level.
     */
    public static function number(string $className, ?string $schoolType): ?int
    {
        return self::isPrimary($schoolType)
            ? self::standardNumber($className)
            : self::formNumber($className);
    }

    /**
     * Whether a class name should appear in this school's class lists.
     */
    public static function isAllowed(string $className, ?string $schoolType, bool $hasALevel): bool
    {
        $n = self::number($className, $schoolType);
        if ($n === null) {
            return false;
        }

        $max = self::isPrimary($schoolType) ? 7 : ($hasALevel ? 6 : 4);

        return $n >= 1 && $n <= $max;
    }

    private static function formNumber(string $className): ?int
    {
        $name = strtolower(trim($className));
        if (preg_match('/\bpre/', $name)) {
            return null; // pre-form classes are not part of the secondary levels
        }

        if (preg_match('/\bform[\s_\-]*(\d+|one|two|three|four|five|six)\b/', $name, $m)) {
            return self::toInt($m[1]);
        }

        return null;
    }

    private static function standardNumber(string $className): ?int
    {
        $name = strtolower(trim($className));
        if (preg_match('/\b(?:standard|std)[\s_\-]*(\d+|one|two|three|four|five|six|seven)\b/', $name, $m)) {
            return self::toInt($m[1]);
        }

        return null;
    }

    private static function toInt(string $token): int
    {
        return ctype_digit($token) ? (int) $token : (self::WORDS[$token] ?? 0);
    }
}
