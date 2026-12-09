<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use App\Services\MobileApiTokenService;

$teacher = Teacher::where('employee_number', 'T1234')->where('schoolID', 3)->first();
$user = User::where('name', 'T1234')->first();
$token = app(MobileApiTokenService::class)->issue($user, [
    'schoolID' => $teacher->schoolID,
    'teacherID' => $teacher->id,
], 'probe-approve-compare')['token'];

$base = 'http://192.168.100.105:5000';
$h = [
    'Authorization: Bearer ' . $token,
    'Accept: application/json',
    'Content-Type: application/json',
];

function hit($url, $h) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $h,
        CURLOPT_TIMEOUT => 120,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$status, $body];
}

[$s, $b] = hit("$base/api/v1/teacher/result-approvals/45", $h);
$hub = json_decode($b, true);
echo "HUB HTTP={$s}\n";
$data = $hub['data'] ?? [];
echo 'hub.keys=' . implode(',', array_keys($data)) . "\n";
echo 'has_results_key=' . (array_key_exists('results', $data) ? 'yes' : 'NO') . "\n";
echo 'overall_statistics=' . (empty($data['overall_statistics']) ? 'empty/null' : 'present keys=' . implode(',', array_keys((array) $data['overall_statistics']))) . "\n";
echo 'class_statistics_count=' . (is_array($data['class_statistics'] ?? null) ? count($data['class_statistics']) : 'n/a') . "\n";
echo 'classes=' . count($data['classes'] ?? []) . ' subclasses=' . count($data['subclasses'] ?? []) . "\n";
echo 'chain=' . count($data['chain'] ?? []) . "\n";

[$s, $b] = hit("$base/api/v1/teacher/result-approvals/45/filtered", $h);
$f = json_decode($b, true);
echo "\nFILTERED HTTP={$s}\n";
echo 'filtered.keys=' . implode(',', array_keys($f ?? [])) . "\n";
echo 'results_groups=' . count($f['results'] ?? []) . "\n";
if (!empty($f['results'][0])) {
    $g = $f['results'][0];
    echo 'group0 keys=' . implode(',', array_keys($g)) . "\n";
    echo 'group0 students=' . count($g['students'] ?? []) . "\n";
    if (!empty($g['students'][0])) {
        echo 'student0 keys=' . implode(',', array_keys($g['students'][0])) . "\n";
        echo 'student0 subjects=' . count($g['students'][0]['subjects'] ?? []) . "\n";
    }
}
echo 'stats=' . (isset($f['statistics']) ? 'yes' : 'no') . ' overall=' . (isset($f['overall_statistics']) ? 'yes' : 'no') . "\n";
echo 'body_sample=' . substr($b, 0, 500) . "\n";
