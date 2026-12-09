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

function http_json(string $method, string $url, ?string $token = null, ?array $body = null): array
{
    $ch = curl_init($url);
    $headers = ['Accept: application/json', 'Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 90,
    ];
    if ($body !== null) {
        $opts[CURLOPT_POSTFIELDS] = json_encode($body);
    }
    curl_setopt_array($ch, $opts);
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

$login = http_json('POST', $base . '/api/v1/auth/login', null, [
    'username' => $teacher->employee_number,
    'password' => $pass,
    'device_name' => 'probe-actions',
]);
$token = $login['json']['data']['token'] ?? null;
if (!$token) {
    fwrite(STDERR, "login fail\n" . substr($login['raw'], 0, 300));
    exit(1);
}
echo "LOGIN_OK\n";

$perms = DB::table('permissions')->where('role_id', $role->id)->select('name', 'permission_category')->get();
echo 'perm_count=' . $perms->count() . "\n";
echo 'sample=' . json_encode($perms->take(15)->values()) . "\n";

$hubs = [
    'manageExamination' => 'examination',
    'manageResults' => 'result',
    'manageSubjects' => 'subject',
    'manageClasses' => 'classes',
    'manage_student' => 'student',
    'timeTable' => 'timetable',
    'manage_fees' => 'fees',
    'manage_library' => 'library',
    'manage_accomodation' => 'accommodation',
];

foreach ($hubs as $path => $key) {
    $r = http_json('GET', $base . '/api/v1/teacher/' . $path, $token);
    $page = $r['json']['data']['page_actions'] ?? null;
    $row = $r['json']['data']['row_actions'] ?? null;
    $enPage = $r['json']['data']['enabled_page_actions'] ?? [];
    $enRow = $r['json']['data']['enabled_row_actions'] ?? [];
    echo sprintf(
        "%s HTTP=%d page=%s/%s row=%s/%s\n",
        $path,
        $r['status'],
        count($enPage),
        is_array($page) ? count($page) : 'MISSING',
        count($enRow),
        is_array($row) ? count($row) : 'MISSING'
    );
    if ($r['status'] !== 200 || !is_array($page)) {
        echo substr($r['raw'], 0, 350) . "\n";
    }
}

$blocks = http_json('GET', $base . '/api/v1/teacher/accommodation/blocks', $token);
echo 'accommodation/blocks HTTP=' . $blocks['status'] . ' success=' . var_export($blocks['json']['success'] ?? null, true) . "\n";
if ($blocks['status'] >= 400) {
    echo substr($blocks['raw'], 0, 300) . "\n";
}
