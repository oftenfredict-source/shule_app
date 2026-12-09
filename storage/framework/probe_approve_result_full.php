<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use App\Services\MobileApiTokenService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$teacher = Teacher::where('employee_number', 'T1234')->where('schoolID', 3)->first();
$user = User::where('name', 'T1234')->first();
$token = app(MobileApiTokenService::class)->issue($user, [
    'schoolID' => $teacher->schoolID,
    'teacherID' => $teacher->id,
], 'probe-full-approve')['token'];

$base = 'http://192.168.100.105:5000';
$apiH = [
    'Authorization: Bearer ' . $token,
    'Accept: application/json',
    'Content-Type: application/json',
];

function req($method, $url, $headers = [], $body = null) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, is_string($body) ? $body : http_build_query($body));
    }
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    return [
        'status' => $status,
        'headers' => substr((string) $raw, 0, $headerSize),
        'body' => substr((string) $raw, $headerSize),
    ];
}

// --- Mobile hub ---
$hub = req('GET', "$base/api/v1/teacher/result-approvals/45", $apiH);
$hubJ = json_decode($hub['body'], true);
$d = $hubJ['data'] ?? [];
echo "=== MOBILE HUB ===\n";
echo "HTTP={$hub['status']} success=" . var_export($hubJ['success'] ?? null, true) . "\n";
echo "results_total_count=" . ($d['results_total_count'] ?? 'MISSING') . "\n";
echo "results_groups=" . count($d['results'] ?? []) . "\n";
echo "results_error=" . ($d['results_error'] ?? 'null') . "\n";
echo "overall_statistics.total_students=" . ($d['overall_statistics']['total_students'] ?? '?') . "\n";
echo "overall_statistics.total_results=" . ($d['overall_statistics']['total_results'] ?? '?') . "\n";
echo "attendance_stats=" . (empty($d['attendance_stats']) ? 'null/empty' : 'present') . "\n";
echo "classes=" . count($d['classes'] ?? []) . " subclasses=" . count($d['subclasses'] ?? []) . "\n";
echo "chain=" . count($d['chain'] ?? []) . "\n";
$subjNames = [];
$studentCount = 0;
foreach ($d['results'] ?? [] as $g) {
    $studentCount += count($g['students'] ?? []);
    foreach ($g['students'] ?? [] as $st) {
        foreach ($st['subjects'] ?? [] as $sub) {
            $subjNames[$sub['subject_name'] ?? '?'] = true;
        }
    }
}
echo "students_in_results={$studentCount} unique_subjects=" . implode(',', array_keys($subjNames)) . "\n";

// --- Web login + page + ajax (same as browser) ---
$cookie = tempnam(sys_get_temp_dir(), 'ar');
$loginPage = req('GET', "$base/login", ["Cookie: "]);
// extract cookie jar manually via curl with cookie file
$ch = curl_init("$base/login");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_FOLLOWLOCATION => true,
]);
$html = curl_exec($ch);
curl_close($ch);
preg_match('/name="_token"\s+value="([^"]+)"/', (string) $html, $m);
$csrf = $m[1] ?? '';

$ch = curl_init("$base/auth");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        '_token' => $csrf,
        'username' => 'T1234',
        'password' => 'academic123',
    ]),
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest'],
]);
$authRaw = curl_exec($ch);
$authStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$authBody = substr((string) $authRaw, strpos((string) $authRaw, "\r\n\r\n") + 4);
$authJ = json_decode($authBody, true);
echo "\n=== WEB LOGIN ===\nHTTP={$authStatus} redirect=" . ($authJ['redirect'] ?? 'n/a') . "\n";

$ch = curl_init("$base/approve_result/45");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_FOLLOWLOCATION => true,
]);
$page = curl_exec($ch);
$pageStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "\n=== WEB PAGE ===\nHTTP={$pageStatus} len=" . strlen((string) $page) . "\n";
echo "has_resultsContainer=" . (str_contains((string) $page, 'resultsContainer') ? 'yes' : 'no') . "\n";
echo "has_statisticsSection=" . (str_contains((string) $page, 'statisticsSection') ? 'yes' : 'no') . "\n";
echo "has_attendance=" . (str_contains((string) $page, 'attendance') ? 'yes' : 'no') . "\n";
echo "has_approve_btn=" . (str_contains((string) $page, 'Approve') ? 'yes' : 'no') . "\n";

// Refresh csrf from page if present
preg_match('/name="csrf-token"\s+content="([^"]+)"/', (string) $page, $m2);
$csrf2 = $m2[1] ?? $csrf;

$ch = curl_init("$base/get_filtered_results_for_approval/45?main_class_id=all&subclass_id=all");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-CSRF-TOKEN: ' . $csrf2],
]);
$webFiltered = curl_exec($ch);
$webFilteredStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$wf = json_decode((string) $webFiltered, true);
echo "\n=== WEB AJAX FILTERED ===\nHTTP={$webFilteredStatus}\n";
echo "groups=" . count($wf['results'] ?? []) . " total=" . ($wf['total_count'] ?? '?') . "\n";
$wStudents = 0;
$wSubj = [];
foreach ($wf['results'] ?? [] as $g) {
    $wStudents += count($g['students'] ?? []);
    echo "  group {$g['class_name']}/{$g['subclass_name']} students=" . count($g['students'] ?? []) . "\n";
    foreach ($g['students'] ?? [] as $st) {
        foreach ($st['subjects'] ?? [] as $sub) {
            $wSubj[$sub['subject_name'] ?? '?'] = true;
        }
    }
}
echo "students={$wStudents} subjects=" . implode(',', array_keys($wSubj)) . "\n";
echo "stats_keys=" . implode(',', array_keys($wf['statistics'] ?? [])) . "\n";

// Compare counts
echo "\n=== COMPARE ===\n";
echo "mobile_results_total=" . ($d['results_total_count'] ?? 0) . " web_total=" . ($wf['total_count'] ?? 0) . "\n";
echo "mobile_groups=" . count($d['results'] ?? []) . " web_groups=" . count($wf['results'] ?? []) . "\n";
echo "mobile_students={$studentCount} web_students={$wStudents}\n";
echo "same_payload_shape=" . (json_encode($d['results'] ?? null) === json_encode($wf['results'] ?? null) ? 'YES' : 'NO') . "\n";

// Raw DB subject diversity for exam 45
$subjects = DB::table('results')
    ->join('class_subjects', 'results.class_subjectID', '=', 'class_subjects.class_subjectID')
    ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
    ->where('results.examID', 45)
    ->whereNotNull('results.marks')
    ->select('school_subjects.subject_name', DB::raw('COUNT(*) as c'))
    ->groupBy('school_subjects.subject_name')
    ->get();
echo "\nDB subjects for exam 45:\n";
foreach ($subjects as $s) {
    echo "  {$s->subject_name} => {$s->c}\n";
}

@unlink($cookie);
