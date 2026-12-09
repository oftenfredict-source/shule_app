<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use App\Services\MobileApiTokenService;
use Illuminate\Support\Facades\Hash;

$user = User::where('name', 'T1234')->first();
echo 'pass_academic123=' . (Hash::check('academic123', $user->password) ? 'YES' : 'NO') . "\n";

$teacher = Teacher::where('employee_number', 'T1234')->where('schoolID', 3)->first();
$token = app(MobileApiTokenService::class)->issue($user, [
    'schoolID' => $teacher->schoolID,
    'teacherID' => $teacher->id,
], 'dump')['token'];

$base = 'http://192.168.100.105:5000';
$ch = curl_init("$base/api/v1/teacher/result-approvals/45");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token,
        'Accept: application/json',
    ],
    CURLOPT_TIMEOUT => 120,
]);
$body = curl_exec($ch);
curl_close($ch);
$j = json_decode($body, true);
$d = $j['data'] ?? [];

echo "bytes=" . strlen($body) . "\n";
echo "top_keys=" . implode(',', array_keys($d)) . "\n";
echo "results_total_count=" . ($d['results_total_count'] ?? 'null') . "\n";
echo "results_statistics_keys=" . implode(',', array_keys($d['results_statistics'] ?? [])) . "\n";
echo "overall_statistics_keys=" . implode(',', array_keys($d['overall_statistics'] ?? [])) . "\n";
echo "attendance_keys=" . implode(',', array_keys($d['attendance_stats'] ?? [])) . "\n";
echo "by_subject_count=" . count($d['attendance_stats']['by_subject'] ?? []) . "\n";

// Write compact summary for inspection
$summary = [
    'examination' => $d['examination'] ?? null,
    'current_approval' => $d['current_approval'] ?? null,
    'can_approve' => $d['can_approve'] ?? null,
    'chain' => $d['chain'] ?? null,
    'results_total_count' => $d['results_total_count'] ?? null,
    'results_filters' => $d['results_filters'] ?? null,
    'results_group_count' => count($d['results'] ?? []),
    'results_groups' => array_map(function ($g) {
        return [
            'class' => $g['class_name'] ?? null,
            'subclass' => $g['subclass_name'] ?? null,
            'students' => count($g['students'] ?? []),
            'sample_student' => isset($g['students'][0]) ? [
                'name' => $g['students'][0]['student_name'] ?? null,
                'subjects' => count($g['students'][0]['subjects'] ?? []),
                'subject_names' => array_column($g['students'][0]['subjects'] ?? [], 'subject_name'),
            ] : null,
        ];
    }, $d['results'] ?? []),
    'results_statistics' => $d['results_statistics'] ?? null,
    'overall_statistics' => $d['overall_statistics'] ?? null,
    'attendance_stats' => $d['attendance_stats'] ?? null,
];
file_put_contents(__DIR__ . '/approve_result_45_summary.json', json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "wrote approve_result_45_summary.json\n";
