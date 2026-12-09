<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

$phone = '255622731325';
$pass = 'watchman123';

$user = User::where('name', $phone)->firstOrFail();
$user->password = Hash::make($pass);
$user->user_type = 'Watchman';
$user->save();

// Clear login rate limits for common keys
foreach (['127.0.0.1', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}
echo "password_set={$pass}\n";
echo 'verify=' . (Hash::check($pass, $user->fresh()->password) ? 'YES' : 'NO') . "\n";

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';

function attempt(string $base, string $user, string $pass): void
{
    $cookie = tempnam(sys_get_temp_dir(), 'wm');
    $ch = curl_init($base . '/login');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    $html = curl_exec($ch);
    curl_close($ch);
    $token = null;
    if (preg_match('/name="_token"\s+value="([^"]+)"/', (string) $html, $m)) {
        $token = $m[1];
    }

    // fresh cookie jar implies logged out
    $ch = curl_init($base . '/auth');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'X-Requested-With: XMLHttpRequest',
        ],
        CURLOPT_POSTFIELDS => http_build_query([
            '_token' => $token,
            'username' => $user,
            'password' => $pass,
        ]),
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    echo "AJAX HTTP={$status}\n";
    $parts = explode("\r\n\r\n", (string) $raw, 2);
    echo 'AJAX body=' . substr($parts[1] ?? $raw, 0, 400) . "\n";
    @unlink($cookie);
}

attempt($base, $phone, $pass);
attempt($base, $phone, 'WRONG');
