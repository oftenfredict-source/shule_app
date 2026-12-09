<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use App\Services\MobileApiTokenService;

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';

$user = User::where('name', 'T007')->first();
if (!$user) {
    fwrite(STDERR, "No user T007\n");
    exit(1);
}

if (!$user->user_type) {
    $user->user_type = 'teacher';
    $user->save();
}

$teacher = Teacher::where('employee_number', 'T007')->first();
$issued = app(MobileApiTokenService::class)->issue($user, [
    'schoolID' => $teacher->schoolID ?? null,
    'teacherID' => $teacher->id ?? null,
], 'probe-ca-attendance');

$bearer = $issued['token'];
echo 'TOKEN issued for user=' . $user->id . ' teacher=' . ($teacher->id ?? 'n/a') . "\n";

$headers = [
    'Authorization: Bearer ' . $bearer,
    'Accept: application/json',
];

foreach ([
    $base . '/api/v1/teacher/character-assessment',
    $base . '/api/v1/teacher/attendance',
    $base . '/api/v1/teacher/attendance?filter_type=month',
] as $url) {
    $res = probe_request('GET', $url, null, $headers);
    $json = json_decode($res['body'], true);
    echo "\n=== {$url} ===\n";
    echo "HTTP {$res['status']} success=" . var_export($json['success'] ?? null, true) . "\n";
    if (isset($json['data']) && is_array($json['data'])) {
        echo 'data.keys=' . implode(',', array_keys($json['data'])) . "\n";
        if (array_key_exists('period_status', $json['data'])) {
            echo 'period_status=' . $json['data']['period_status']
                . ' assignments=' . count($json['data']['assignments'] ?? [])
                . ' can_assess=' . var_export($json['data']['can_assess'] ?? null, true) . "\n";
        }
        if (array_key_exists('filter_type', $json['data'])) {
            echo 'filter_type=' . $json['data']['filter_type']
                . ' period_label=' . ($json['data']['period_label'] ?? '') . "\n";
            echo 'daily_records=' . count($json['data']['daily_records'] ?? []) . "\n";
            if (!empty($json['message'])) {
                echo 'message=' . $json['message'] . "\n";
            }
        }
    } else {
        echo substr($res['body'], 0, 1000) . "\n";
    }
}

function probe_request(string $method, string $url, ?array $json = null, array $headers = []): array
{
    $ch = curl_init($url);
    $hdrs = array_merge(['Content-Type: application/json'], $headers);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $hdrs,
        CURLOPT_TIMEOUT => 90,
    ]);
    if ($json !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json));
    }
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($body === false) {
        $body = 'CURL_ERROR: ' . curl_error($ch);
    }
    curl_close($ch);

    return ['status' => $status, 'body' => $body];
}
