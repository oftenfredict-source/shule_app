<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode(['username' => 'TTRN26120113081601', 'password' => '123456'])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;
if (!$token) {
    fwrite(STDERR, "Login failed: ".$login->getContent()."\n");
    exit(1);
}

function hit($kernel, $token, $uri)
{
    $res = $kernel->handle(Illuminate\Http\Request::create($uri, 'GET', [], [], [], [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => 'Bearer '.$token,
    ]));

    return [$res->getStatusCode(), json_decode($res->getContent(), true), $res->getContent()];
}

$studentID = 758553785;
$yearId = null;

[$s, $d] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$studentID}");
echo "DETAIL status={$s}\n";
echo json_encode([
    'success' => $d['success'] ?? null,
    'tabs' => array_keys($d['tabs'] ?? []),
    'selected_year' => $d['academic']['selected_academic_year_id'] ?? null,
    'years_count' => count($d['academic']['years'] ?? []),
    'years_first' => ($d['academic']['years'][0] ?? null),
    'widgets' => array_map(fn ($w) => $w['key'] ?? null, $d['academic']['widgets'] ?? []),
    'error' => $d['error'] ?? $d['message'] ?? null,
], JSON_PRETTY_PRINT)."\n";

$yearId = $d['academic']['selected_academic_year_id'] ?? null;

[$s2, $y] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$studentID}/academic/years");
echo "YEARS status={$s2} count=".count($y['years'] ?? [])."\n";
echo json_encode($y['years'][0] ?? $y, JSON_PRETTY_PRINT)."\n";
if (!$yearId) {
    $yearId = $y['years'][0]['academic_yearID'] ?? null;
}

foreach ([
    "class?academic_year_id={$yearId}",
    "terms?academic_year_id={$yearId}",
    "attendance?academic_year_id={$yearId}",
    "payments?academic_year_id={$yearId}",
    "debts?academic_year_id={$yearId}",
] as $path) {
    [$st, $body, $raw] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$studentID}/academic/{$path}");
    echo "\n=== {$path} status={$st} ===\n";
    if (!is_array($body)) {
        echo substr((string) $raw, 0, 400)."\n";
        continue;
    }
    $keys = array_keys($body);
    echo 'keys='.implode(',', $keys)."\n";
    if (isset($body['classes'])) {
        echo 'classes='.json_encode($body['classes'])."\n";
    } elseif (isset($body['terms'])) {
        echo 'terms='.json_encode($body['terms'])."\n";
    } elseif (isset($body['attendance'])) {
        echo 'attendance_count='.count($body['attendance'])." sample=".json_encode($body['attendance'][0] ?? null)."\n";
    } elseif (isset($body['payments'])) {
        echo 'payments_count='.count($body['payments'])." sample=".json_encode($body['payments'][0] ?? null)."\n";
    } elseif (isset($body['debts']) || isset($body['total_debt'])) {
        echo json_encode([
            'total_debt' => $body['total_debt'] ?? null,
            'debts_count' => count($body['debts'] ?? []),
            'sample' => ($body['debts'][0] ?? null),
        ], JSON_PRETTY_PRINT)."\n";
    } else {
        echo substr(json_encode($body, JSON_PRETTY_PRINT), 0, 600)."\n";
    }
}
