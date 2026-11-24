<?php

namespace App\Services;

use App\Models\School;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class OnlineApplicationApplyTokenService
{
    private const TTL_HOURS = 48;

    /** Legacy Crypt-based school tokens expired after this many days. */
    private const SCHOOL_TTL_DAYS = 365;

    public function encode(int $schoolID, int $classID, ?int $academicYearID = null): string
    {
        $payload = json_encode([
            'type' => 'apply',
            'school' => $schoolID,
            'class' => $classID,
            'year' => $academicYearID,
            'exp' => now()->addHours(self::TTL_HOURS)->timestamp,
        ]);

        return $this->toUrlSafe(Crypt::encryptString($payload));
    }

    /**
     * @return array{schoolID:int, classID:int, academicYearID:?int}
     */
    public function decode(string $token): array
    {
        $data = $this->decryptPayload($token);

        $schoolID = (int) ($data['school'] ?? 0);
        $classID = (int) ($data['class'] ?? 0);
        $academicYearID = isset($data['year']) ? (int) $data['year'] : null;
        $exp = (int) ($data['exp'] ?? 0);

        if ($schoolID <= 0 || $classID <= 0) {
            throw new \InvalidArgumentException('Invalid application link.');
        }

        if ($exp > 0 && now()->timestamp > $exp) {
            throw new \InvalidArgumentException('This application link has expired. Please start again from the school list.');
        }

        return [
            'schoolID' => $schoolID,
            'classID' => $classID,
            'academicYearID' => $academicYearID ?: null,
        ];
    }

    public function applyUrl(int $schoolID, int $classID, ?int $academicYearID = null): string
    {
        return route('online_application.apply', [
            'token' => $this->encode($schoolID, $classID, $academicYearID),
        ]);
    }

    /**
     * Stable, deterministic school landing token (safe for sitemap + canonical).
     * Format: {schoolID}.{hmac32} - does not rotate on each request.
     */
    public function encodeSchool(int $schoolID): string
    {
        if ($schoolID <= 0) {
            throw new \InvalidArgumentException('Invalid school link.');
        }

        return $schoolID . '.' . $this->schoolSignature($schoolID);
    }

    public function isStableSchoolToken(string $token): bool
    {
        return (bool) preg_match('/^\d+\.[a-f0-9]{32}$/i', $token);
    }

    public function decodeSchool(string $token): int
    {
        if ($this->isStableSchoolToken($token)) {
            [$schoolIDRaw, $sig] = explode('.', $token, 2);
            $schoolID = (int) $schoolIDRaw;
            if ($schoolID <= 0 || !$this->schoolSignatureMatches($schoolID, $sig)) {
                throw new \InvalidArgumentException('Invalid school link.');
            }

            return $schoolID;
        }

        // Legacy Laravel Crypt tokens (random IV each encode - bad for SEO).
        $data = $this->decryptPayload($token);

        $schoolID = (int) ($data['school'] ?? 0);
        $exp = (int) ($data['exp'] ?? 0);
        $type = (string) ($data['type'] ?? 'school');

        if ($schoolID <= 0) {
            throw new \InvalidArgumentException('Invalid school link.');
        }

        // Reject class-apply tokens on the school landing route.
        if ($type === 'apply' || !empty($data['class'])) {
            throw new \InvalidArgumentException('Invalid school link.');
        }

        if ($exp > 0 && now()->timestamp > $exp) {
            throw new \InvalidArgumentException('This school application link has expired. Please request a new link.');
        }

        return $schoolID;
    }

    /**
     * Recover school ID from a branded share link whose HMAC was signed with an old APP_KEY.
     * Requires matching school-name slug so random IDs cannot be probed without knowing the name.
     */
    public function resolveSchoolIdFromStaleBrandedToken(string $token, ?string $schoolSlug): ?int
    {
        if (!$this->isStableSchoolToken($token) || $schoolSlug === null || trim($schoolSlug) === '') {
            return null;
        }

        [$schoolIDRaw] = explode('.', $token, 2);
        $schoolID = (int) $schoolIDRaw;
        if ($schoolID <= 0) {
            return null;
        }

        $schoolName = School::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->value('school_name');

        if (!$schoolName) {
            return null;
        }

        if (strcasecmp($this->schoolSlug((string) $schoolName), (string) $schoolSlug) !== 0) {
            return null;
        }

        return $schoolID;
    }

    /**
     * URL-safe school name for branded admission links.
     * Example: "Green Valley Secondary" → "green-valley-secondary"
     */
    public function schoolSlug(?string $schoolName): string
    {
        $slug = Str::slug((string) $schoolName);

        return $slug !== '' ? $slug : 'school';
    }

    public function resolveSchoolName(int $schoolID, ?string $schoolName = null): string
    {
        if (is_string($schoolName) && trim($schoolName) !== '') {
            return trim($schoolName);
        }

        return (string) (School::where('schoolID', $schoolID)->value('school_name') ?: 'School');
    }

    /**
     * Public school application link with school name in the path.
     * Example: https://shulexpert.com/online-application/s/green-valley-secondary/12.abc...
     */
    public function schoolUrl(int $schoolID, ?string $schoolName = null): string
    {
        $name = $this->resolveSchoolName($schoolID, $schoolName);

        return $this->publicAbsoluteUrl(route('online_application.school', [
            'schoolSlug' => $this->schoolSlug($name),
            'token' => $this->encodeSchool($schoolID),
        ], false));
    }

    /**
     * In-app school landing URL (same host as the request - local/LAN/prod).
     */
    public function localSchoolUrl(int $schoolID, ?string $schoolName = null): string
    {
        $name = $this->resolveSchoolName($schoolID, $schoolName);

        return route('online_application.school', [
            'schoolSlug' => $this->schoolSlug($name),
            'token' => $this->encodeSchool($schoolID),
        ], false);
    }

    /**
     * Build an absolute URL on the public production domain (https://shulexpert.com).
     */
    public function publicAbsoluteUrl(string $pathOrUrl): string
    {
        $base = rtrim((string) config('shulexpert.public_url', 'https://shulexpert.com'), '/');

        if (preg_match('#^https?://#i', $pathOrUrl)) {
            $path = parse_url($pathOrUrl, PHP_URL_PATH) ?: '/';
            $query = parse_url($pathOrUrl, PHP_URL_QUERY);
            $fragment = parse_url($pathOrUrl, PHP_URL_FRAGMENT);
            $url = $base . $path;
            if ($query) {
                $url .= '?' . $query;
            }
            if ($fragment) {
                $url .= '#' . $fragment;
            }

            return $url;
        }

        return $base . '/' . ltrim($pathOrUrl, '/');
    }

    private function schoolSignature(int $schoolID): string
    {
        return substr(hash_hmac('sha256', 'oa-school-v1:' . $schoolID, $this->signingKey()), 0, 32);
    }

    private function schoolSignatureMatches(int $schoolID, string $sig): bool
    {
        $sig = strtolower(trim($sig));
        foreach ($this->signingKeys() as $key) {
            $expected = substr(hash_hmac('sha256', 'oa-school-v1:' . $schoolID, $key), 0, 32);
            if (hash_equals($expected, $sig)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Prefer a stable OA school key so APP_KEY rotation does not break share links.
     *
     * @return list<string>
     */
    private function signingKeys(): array
    {
        $keys = [];
        foreach ([
            (string) config('shulexpert.online_application_school_key', ''),
            (string) config('shulexpert.online_application_school_key_previous', ''),
            (string) config('app.key'),
        ] as $raw) {
            $normalized = $this->normalizeSigningKey($raw);
            if ($normalized !== '' && !in_array($normalized, $keys, true)) {
                $keys[] = $normalized;
            }
        }

        if ($keys === []) {
            $keys[] = 'shulexpert-oa-school';
        }

        return $keys;
    }

    private function signingKey(): string
    {
        return $this->signingKeys()[0];
    }

    private function normalizeSigningKey(string $key): string
    {
        $key = trim($key);
        if ($key === '') {
            return '';
        }

        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        return $key;
    }

    /**
     * @return array<string, mixed>
     */
    private function decryptPayload(string $token): array
    {
        try {
            $json = Crypt::decryptString($this->fromUrlSafe($token));
            return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException $e) {
            throw new \InvalidArgumentException('Invalid or expired link.');
        }
    }

    private function toUrlSafe(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function fromUrlSafe(string $value): string
    {
        $b64 = strtr($value, '-_', '+/');
        $pad = strlen($b64) % 4;
        if ($pad > 0) {
            $b64 .= str_repeat('=', 4 - $pad);
        }

        $decoded = base64_decode($b64, true);
        if ($decoded === false) {
            throw new \InvalidArgumentException('Invalid link.');
        }

        return $decoded;
    }
}
