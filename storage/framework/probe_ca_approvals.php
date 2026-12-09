<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Services\MobileApiTokenService;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

$teacher = Teacher::where('employee_number', 'T1234')->where('schoolID', 3)->first();
$user = User::where('name', 'T1234')->first();
$user->user_type = 'Teacher';
$user->save();

$issued = app(MobileApiTokenService::class)->issue($user, [
    'schoolID' => $teacher->schoolID,
    'teacherID' => $teacher->id,
], 'probe-academic-approvals');
$token = $issued['token'];
$base = 'http://192.168.100.105:5000';
$h = ['Authorization: Bearer ' . $token, 'Accept: application/json', 'Content-Type: application/json'];

echo "teacher={$teacher->id} roles=" . json_encode(DB::table('role_user')->where('teacher_id', $teacher->id)->pluck('role_id')) . "\n";

// DB pending result approvals for Academic role 14
$ra = DB::table('result_approvals')
    ->where('role_id', 14)
    ->whereIn('status', ['pending', 'rejected'])
    ->orderByDesc('examID')
    ->limit(20)
    ->get();
echo "result_approvals_role14=" . $ra->count() . "\n";
foreach ($ra as $r) {
    echo "  exam={$r->examID} order={$r->approval_order} status={$r->status} id={$r->result_approvalID}\n";
}

$exam45 = DB::table('result_approvals')->where('examID', 45)->orderBy('approval_order')->get();
echo "exam45_chain:\n";
foreach ($exam45 as $r) {
    echo "  order={$r->approval_order} role={$r->role_id} special={$r->special_role_type} status={$r->status}\n";
}

$paper = DB::table('paper_approval_logs')->where('role_id', 14)->where('status', 'pending')->count();
echo "paper_logs_pending_role14={$paper}\n";

function hit($method, $url, $h, $json = null) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $h,
        CURLOPT_TIMEOUT => 90,
        CURLOPT_POSTFIELDS => $json ? json_encode($json) : null,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$status, $body];
}

[$s, $b] = hit('GET', "$base/api/v1/teacher/capabilities", $h);
$j = json_decode($b, true);
echo "\nCAPS HTTP={$s} badges=" . json_encode($j['data']['badges'] ?? $j['badges'] ?? null) . "\n";
echo 'roles=' . json_encode($j['data']['roles'] ?? null) . "\n";

[$s, $b] = hit('GET', "$base/api/v1/teacher/dashboard", $h);
$j = json_decode($b, true);
$ap = $j['data']['approvals'] ?? null;
echo "\nDASH HTTP={$s}\n";
echo 'pending_count=' . count($ap['pending'] ?? []) . ' special=' . count($ap['special'] ?? []) . ' waiting=' . count($ap['waiting'] ?? []) . "\n";
if (!empty($ap['pending'])) {
    echo 'pending0=' . json_encode($ap['pending'][0]) . "\n";
}
if (!empty($ap['waiting'])) {
    echo 'waiting0=' . json_encode($ap['waiting'][0]) . "\n";
}

[$s, $b] = hit('GET', "$base/api/v1/teacher/exam-paper-approvals", $h);
$j = json_decode($b, true);
echo "\nPAPER_APPROVALS HTTP={$s} pending_count=" . ($j['data']['pending_count'] ?? '?') . "\n";

[$s, $b] = hit('GET', "$base/api/v1/teacher/result-approvals", $h);
$j = json_decode($b, true);
echo "\nRESULT_LIST HTTP={$s} pending_count=" . ($j['data']['pending_count'] ?? '?') . "\n";
if (!empty($j['data']['pending'][0])) {
    echo 'first=' . json_encode($j['data']['pending'][0]) . "\n";
}

[$s, $b] = hit('GET', "$base/api/v1/teacher/result-approvals/45", $h);
$j = json_decode($b, true);
echo "\nRESULT_HUB45 HTTP={$s} success=" . var_export($j['success'] ?? null, true) . "\n";
if (isset($j['data'])) {
    echo 'keys=' . implode(',', array_keys($j['data'])) . "\n";
    echo 'can_approve=' . var_export($j['data']['can_approve'] ?? null, true)
        . ' role=' . ($j['data']['current_approval']['role_name'] ?? '') . "\n";
} else {
    echo substr($b, 0, 400) . "\n";
}

[$s, $b] = hit('GET', "$base/api/v1/teacher/result-approvals/45/filtered", $h);
echo "\nFILTERED45 HTTP={$s} body=" . substr($b, 0, 200) . "\n";
