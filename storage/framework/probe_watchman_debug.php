<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Watchman;
use App\Models\School;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

$phone = '255622731325';
$pass = 'Watchman@123';

$w = Watchman::where('phone_number', $phone)->first();
$u = User::where('name', $phone)->first();

echo "watchman=" . json_encode($w?->toArray()) . "\n";
echo "user=" . json_encode($u?->only(['id','name','email','user_type','schoolID'])) . "\n";
echo "hash=" . ($u && Hash::check($pass, $u->password) ? 'YES' : 'NO') . "\n";

if ($w) {
    $school = School::find($w->schoolID);
    echo "school_login_status=" . var_export($school->login_status ?? null, true) . "\n";
    echo "school_name=" . ($school->school_name ?? '') . "\n";
}

// All users whose name looks like this phone
$variants = [$phone, '0' . substr($phone, -9), substr($phone, -9), '+' . $phone];
foreach ($variants as $v) {
    $rows = User::where('name', $v)->get(['id','name','user_type']);
    echo "variant {$v}: count={$rows->count()} " . $rows->map(fn($r) => "{$r->id}/{$r->user_type}")->implode(',') . "\n";
}

// Force reset again + sync first_name password style too
if ($u) {
    $u->password = Hash::make($pass);
    if ($u->user_type !== 'Watchman') {
        echo "FIXING user_type from {$u->user_type} to Watchman\n";
        $u->user_type = 'Watchman';
    }
    $u->save();
    echo "rehashed OK\n";
}

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';
$cookie = tempnam(sys_get_temp_dir(), 'wm');

$ch = curl_init($base . '/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_FOLLOWLOCATION => true,
]);
$html = curl_exec($ch);
$loginUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
curl_close($ch);
echo "login_page={$loginUrl}\n";

$token = null;
if (preg_match('/name="_token"\s+value="([^"]+)"/', (string) $html, $m)) {
    $token = $m[1];
}

foreach ([$pass, 'Hamid', 'Hamid ally', 'hamid'] as $tryPass) {
    $ch = curl_init($base . '/auth');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            '_token' => $token,
            'username' => $phone,
            'password' => $tryPass,
        ]),
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $loc = preg_match('/^Location:\s*(.+)$/mi', (string) $raw, $m) ? trim($m[1]) : '-';
    $err = (stripos((string) $raw, 'Incorrect') !== false) ? 'INCORRECT' : ((stripos((string) $raw, 'Too many') !== false) ? 'RATE' : 'ok');
    echo "try pass=[{$tryPass}] HTTP={$status} loc={$loc} err={$err}\n";

    // refresh csrf for next attempt
    $ch = curl_init($base . '/login');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    $html = curl_exec($ch);
    curl_close($ch);
    if (preg_match('/name="_token"\s+value="([^"]+)"/', (string) $html, $m)) {
        $token = $m[1];
    }
}

@unlink($cookie);

// Also try mobile API login path
$ch = curl_init($base . '/api/v1/auth/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'username' => $phone,
        'password' => $pass,
        'device_name' => 'watchman-probe',
    ]),
]);
$body = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "mobile_login HTTP={$status} body=" . substr((string) $body, 0, 300) . "\n";
