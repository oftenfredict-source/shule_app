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
    curl_close($ch);

    return ['status' => $status, 'json' => json_decode((string) $raw, true), 'raw' => (string) $raw];
}

function login(string $username, string $password, string $base): ?string
{
    $r = http_json('POST', $base . '/api/v1/auth/login', null, [
        'username' => $username,
        'password' => $password,
        'device_name' => 'probe-hod',
    ]);
    if (!($r['json']['success'] ?? false)) {
        echo "LOGIN_FAIL {$username} HTTP={$r['status']} " . substr($r['raw'], 0, 300) . "\n";
        return null;
    }
    echo "LOGIN_OK {$username}\n";
    return $r['json']['data']['token'] ?? $r['json']['token'] ?? null;
}

$hodDept = DB::table('departments')->where('schoolID', 3)->whereNotNull('head_teacherID')->first();
if (!$hodDept) {
    fwrite(STDERR, "No HOD department\n");
    exit(1);
}
$hod = Teacher::find($hodDept->head_teacherID);
$user = User::where('name', $hod->employee_number)->first();
$pass = 'hodprobe123';
$user->password = Hash::make($pass);
$user->save();
foreach (['127.0.0.1', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}

$token = login($hod->employee_number, $pass, $base);
if (!$token) {
    exit(1);
}

echo "hod_dept={$hodDept->department_name} id={$hodDept->departmentID}\n";

$paths = [
    '/goals/hod/assigned',
    '/goals/team',
    '/department-logbook',
    '/teacher/department-logbook',
];

foreach ($paths as $p) {
    $r = http_json('GET', $base . '/api/v1/teacher' . $p, $token);
    $ok = ($r['json']['success'] ?? false) && $r['status'] === 200;
    echo ($ok ? 'OK ' : 'FAIL ') . "{$p} HTTP={$r['status']} title=" . ($r['json']['data']['title'] ?? '') . ' msg=' . ($r['json']['message'] ?? '') . "\n";
    if (!$ok) {
        echo substr($r['raw'], 0, 400) . "\n";
        continue;
    }
    if (str_contains($p, 'goals')) {
        echo '  tasks=' . count($r['json']['data']['tasks'] ?? []) . ' dept=' . ($r['json']['data']['department']['department_name'] ?? '') . "\n";
    }
    if (str_contains($p, 'logbook')) {
        echo '  depts=' . count($r['json']['data']['departments'] ?? []) .
            ' subjects=' . count($r['json']['data']['subjects'] ?? []) .
            ' classes=' . count($r['json']['data']['classes'] ?? []) . "\n";
    }
}

// Non-HOD deny
$non = Teacher::where('schoolID', 3)->where('status', 'Active')->where('id', '!=', $hod->id)
    ->orderBy('id')->get()
    ->first(fn ($t) => !DB::table('departments')->where('head_teacherID', $t->id)->exists());
$nu = User::where('name', $non->employee_number)->first();
$nu->password = Hash::make('nonhod123');
$nu->save();
$t2 = login($non->employee_number, 'nonhod123', $base);
if ($t2) {
    foreach (['/goals/hod/assigned', '/department-logbook'] as $p) {
        $r = http_json('GET', $base . '/api/v1/teacher' . $p, $t2);
        echo 'DENY ' . $p . ' HTTP=' . $r['status'] . ' msg=' . ($r['json']['message'] ?? '') . "\n";
    }
}
