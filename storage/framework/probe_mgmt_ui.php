<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';

function http_json(string $method, string $url, ?string $token = null): array
{
    $ch = curl_init($url);
    $headers = ['Accept: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 90,
    ]);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['status' => $status, 'json' => json_decode((string) $raw, true), 'raw' => (string) $raw];
}

$role = DB::table('roles')->where('schoolID', 3)->where('name', 'Academic')->first();
$teacherId = DB::table('role_user')->where('role_id', $role->id)->value('teacher_id');
$teacher = Teacher::find($teacherId);
$user = User::where('name', $teacher->employee_number)->first();
$pass = 'academic123';
$user->password = Hash::make($pass);
$user->save();
foreach (['127.0.0.1', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}
$login = http_json('POST', $base . '/api/v1/auth/login');
// login needs body
$ch = curl_init($base . '/api/v1/auth/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'username' => $teacher->employee_number,
        'password' => $pass,
        'device_name' => 'probe-ui',
    ]),
]);
$raw = curl_exec($ch);
curl_close($ch);
$token = json_decode((string) $raw, true)['data']['token'] ?? null;
if (!$token) {
    fwrite(STDERR, "login fail\n$raw\n");
    exit(1);
}
echo "LOGIN_OK\n";

$r = http_json('GET', $base . '/api/v1/teacher/manageClasses', $token);
$d = $r['json']['data'] ?? [];
echo "manageClasses HTTP={$r['status']}\n";
echo 'toolbar=' . json_encode(collect($d['toolbar'] ?? [])->pluck('label')->values()) . "\n";
$card = ($d['cards'][0] ?? null);
if ($card) {
    echo 'first_card=' . json_encode([
        'title' => $card['title'] ?? null,
        'status' => $card['status'] ?? null,
        'stats' => $card['stats'] ?? null,
        'coordinator' => $card['coordinator'] ?? null,
        'actions' => collect($card['actions'] ?? [])->pluck('label')->values(),
    ], JSON_PRETTY_PRINT) . "\n";
} else {
    echo "NO_CARDS\n" . substr($r['raw'], 0, 500) . "\n";
}

foreach (['manageSubjects', 'manage_library', 'manage_fees', 'manageExamination', 'manage_student', 'timeTable', 'manage_accomodation'] as $path) {
    $x = http_json('GET', $base . '/api/v1/teacher/' . $path, $token);
    $xd = $x['json']['data'] ?? [];
    echo sprintf(
        "%s HTTP=%d toolbar=%d cards=%s\n",
        $path,
        $x['status'],
        count($xd['toolbar'] ?? []),
        isset($xd['cards']) ? count($xd['cards']) : (isset($xd['tabs']) ? 'tabs:' . count($xd['tabs']) : 'n/a')
    );
    if ($x['status'] !== 200) {
        echo substr($x['raw'], 0, 250) . "\n";
    }
}
