<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';

function req($method, $url, $token = null, $body = null)
{
    $ch = curl_init($url);
    $h = ['Accept: application/json', 'Content-Type: application/json'];
    if ($token) {
        $h[] = 'Authorization: Bearer ' . $token;
    }
    $o = [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $h, CURLOPT_TIMEOUT => 60];
    if ($body !== null) {
        $o[CURLOPT_POSTFIELDS] = json_encode($body);
    }
    curl_setopt_array($ch, $o);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['status' => $status, 'json' => json_decode((string) $raw, true), 'raw' => (string) $raw];
}

$login = req('POST', $base . '/api/v1/auth/login', null, [
    'username' => '255659163905',
    'password' => 'parent123',
    'device_name' => 'probe',
]);
$token = $login['json']['data']['token'] ?? null;
echo "login={$login['status']} token=" . ($token ? 'yes' : 'no') . "\n";
if (!$token) {
    echo substr($login['raw'], 0, 400) . "\n";
    exit(1);
}

$dash = req('GET', $base . '/api/v1/parent/dashboard', $token);
echo "dashboard HTTP={$dash['status']}\n";
$d = $dash['json']['data'] ?? [];
echo 'stats=' . json_encode($d['statistics'] ?? null) . "\n";
echo 'recent_results_count=' . count($d['recent_results'] ?? []) . "\n";
echo 'recent_results_sample=' . json_encode(array_slice($d['recent_results'] ?? [], 0, 2)) . "\n";
echo 'notifications_count=' . count($d['notifications'] ?? []) . "\n";

$notif = req('GET', $base . '/api/v1/parent/notifications', $token);
echo "notifications HTTP={$notif['status']}\n";
$n = $notif['json'] ?? $notif['json']['data'] ?? null;
// headerNotifications may return top-level keys
echo 'notif_keys=' . json_encode(array_keys($notif['json'] ?? [])) . "\n";
echo 'notif_unread=' . json_encode([
    'unread' => $notif['json']['unread'] ?? null,
    'unread_results' => $notif['json']['unread_results'] ?? null,
    'count_list' => count($notif['json']['notifications'] ?? []),
]) . "\n";
echo 'notif_sample=' . json_encode(array_slice($notif['json']['notifications'] ?? [], 0, 3)) . "\n";

$child = ($d['students'][0]['studentID'] ?? $d['students'][0]['id'] ?? null);
echo "child={$child}\n";

$fees = req('GET', $base . '/api/v1/parent/fees-summary', $token);
echo "fees HTTP={$fees['status']}\n";
$summary = $fees['json']['data']['summary'][0] ?? null;
echo 'fee_row_keys=' . json_encode($summary ? array_keys($summary) : null) . "\n";
echo 'control_sample=' . json_encode([
    'tuition_cn' => $summary['tuition_fees']['control_number'] ?? $summary['control_number'] ?? null,
]) . "\n";

if ($child) {
    $cn1 = req('POST', $base . "/api/v1/parent/students/{$child}/control-number", $token, []);
    echo "control1 HTTP={$cn1['status']} " . json_encode($cn1['json']) . "\n";
    $cn2 = req('POST', $base . "/api/v1/parent/students/{$child}/control-number", $token, []);
    echo "control2 HTTP={$cn2['status']} " . json_encode($cn2['json']) . "\n";

    // Try results without wizard params (what app might do on card click)
    $r0 = req('GET', $base . '/api/v1/parent/results', $token);
    echo "results_bare HTTP={$r0['status']} msg=" . ($r0['json']['message'] ?? '') . " results=" . count($r0['json']['data']['results'] ?? []) . "\n";

    $years = req('GET', $base . "/api/v1/parent/academic-years?student={$child}", $token);
    $opt = $years['json']['data']['options'][0] ?? null;
    echo 'year_opt=' . json_encode($opt) . "\n";
    if ($opt) {
        $exams = req('GET', $base . '/api/v1/parent/exams?term=first_term&academic_yearID=' . $opt['academic_yearID'], $token);
        echo 'exams_count=' . count($exams['json']['data']['exams'] ?? $exams['json']['exams'] ?? []) . "\n";
        $examID = ($exams['json']['data']['exams'][0]['examID'] ?? $exams['json']['exams'][0]['examID'] ?? null);
        if ($examID) {
            $r1 = req('GET', $base . "/api/v1/parent/results?student={$child}&academic_yearID={$opt['academic_yearID']}&term=first_term&type=exam&exam={$examID}", $token);
            echo "results_full HTTP={$r1['status']} results=" . count($r1['json']['data']['results'] ?? []) . " msg=" . ($r1['json']['message'] ?? '') . "\n";
            if (($r1['json']['data']['results'][0] ?? null)) {
                echo 'result0_keys=' . json_encode(array_keys($r1['json']['data']['results'][0])) . "\n";
            } else {
                echo substr($r1['raw'], 0, 500) . "\n";
            }
        }
    }
}
