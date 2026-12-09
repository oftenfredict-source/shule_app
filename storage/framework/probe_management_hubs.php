<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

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
        CURLOPT_TIMEOUT => 60,
    ];
    if ($body !== null) {
        $opts[CURLOPT_POSTFIELDS] = json_encode($body);
    }
    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    return [
        'status' => $status,
        'err' => $err,
        'json' => json_decode((string) $raw, true),
        'raw' => (string) $raw,
    ];
}

function loginTeacher(string $username, string $password, string $base): ?string
{
    $r = http_json('POST', $base . '/api/v1/auth/login', null, [
        'username' => $username,
        'password' => $password,
        'device_name' => 'probe-mgmt',
    ]);
    if (!($r['json']['success'] ?? false)) {
        echo "LOGIN_FAIL {$username} HTTP={$r['status']} " . substr($r['raw'], 0, 300) . "\n";
        return null;
    }
    $token = $r['json']['data']['token'] ?? $r['json']['token'] ?? null;
    echo "LOGIN_OK {$username}\n";
    return $token;
}

// ── Academic (should allow all 9) ───────────────────────────────────────────
$role = DB::table('roles')->where('schoolID', 3)->where('name', 'Academic')->first();
if (!$role) {
    fwrite(STDERR, "No Academic role\n");
    exit(1);
}
$teacherId = DB::table('role_user')->where('role_id', $role->id)->value('teacher_id');
$teacher = Teacher::find($teacherId);
$user = User::where('name', $teacher->employee_number)->where('user_type', 'Teacher')->first()
    ?: User::where('name', $teacher->employee_number)->first();
$pass = 'academic123';
$user->password = Hash::make($pass);
$user->save();
foreach (['127.0.0.1', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}

$academicToken = loginTeacher($teacher->employee_number, $pass, $base);
if (!$academicToken) {
    exit(1);
}

$hubs = [
    'management',
    'manageExamination',
    'manageResults',
    'manageSubjects',
    'manageClasses',
    'manage_student',
    'timeTable',
    'manage_fees',
    'manage_library',
    'manage_accomodation',
];

echo "\n=== Academic hubs ===\n";
foreach ($hubs as $path) {
    $r = http_json('GET', $base . '/api/v1/teacher/' . $path, $academicToken);
    $ok = ($r['json']['success'] ?? false) && $r['status'] === 200;
    $title = $r['json']['data']['title'] ?? '';
    $msg = $r['json']['message'] ?? '';
    $extra = '';
    if ($path === 'management') {
        $vis = count($r['json']['data']['visible_modules'] ?? []);
        $extra = " visible={$vis}";
    } elseif ($path === 'manage_library') {
        $extra = ' books=' . ($r['json']['data']['summary']['total_books'] ?? '?');
    } elseif ($path === 'manageExamination') {
        $extra = ' exams=' . count($r['json']['data']['examinations'] ?? []);
    }
    echo ($ok ? 'OK ' : 'FAIL ') . "{$path} HTTP={$r['status']} {$title} {$msg}{$extra}\n";
    if (!$ok) {
        echo substr($r['raw'], 0, 400) . "\n";
    }
}

$caps = http_json('GET', $base . '/api/v1/teacher/capabilities', $academicToken);
$cats = $caps['json']['data']['management_permission_categories'] ?? [];
echo 'Academic categories=' . json_encode(array_values($cats)) . "\n";

// ── Teacher with minimal / no management categories (deny) ──────────────────
echo "\n=== Deny probe (teacher without library category if possible) ===\n";
$denyTeacher = Teacher::where('schoolID', 3)->where('status', 'Active')
    ->where('id', '!=', $teacher->id)
    ->orderBy('id')
    ->get()
    ->first(function ($t) {
        $roleIds = DB::table('role_user')->where('teacher_id', $t->id)->pluck('role_id');
        if ($roleIds->isEmpty()) {
            return true;
        }
        return !DB::table('permissions')
            ->whereIn('role_id', $roleIds)
            ->where('permission_category', 'library')
            ->exists();
    });

if (!$denyTeacher) {
    echo "No teacher without library category found; skip deny probe\n";
    exit(0);
}

$denyUser = User::where('name', $denyTeacher->employee_number)->where('user_type', 'Teacher')->first()
    ?: User::where('name', $denyTeacher->employee_number)->first();
if (!$denyUser) {
    echo "No login user for deny teacher {$denyTeacher->employee_number}\n";
    exit(0);
}
$denyPass = 'denyprobe123';
$denyUser->password = Hash::make($denyPass);
$denyUser->save();
$denyToken = loginTeacher($denyTeacher->employee_number, $denyPass, $base);
if (!$denyToken) {
    exit(0);
}

$denyCaps = http_json('GET', $base . '/api/v1/teacher/capabilities', $denyToken);
$denyCats = $denyCaps['json']['data']['management_permission_categories'] ?? [];
echo "Deny teacher={$denyTeacher->employee_number} categories=" . json_encode(array_values($denyCats)) . "\n";

$r = http_json('GET', $base . '/api/v1/teacher/manage_library', $denyToken);
echo 'library_deny HTTP=' . $r['status'] . ' code=' . ($r['json']['error_code'] ?? '') . ' msg=' . ($r['json']['message'] ?? '') . "\n";

$r2 = http_json('GET', $base . '/api/v1/teacher/management', $denyToken);
$vis = collect($r2['json']['data']['modules'] ?? [])->where('visible', true)->pluck('key')->values()->all();
$locked = collect($r2['json']['data']['modules'] ?? [])->where('locked', true)->pluck('key')->values()->all();
echo 'management visible=' . json_encode($vis) . "\n";
echo 'management locked=' . json_encode($locked) . "\n";
