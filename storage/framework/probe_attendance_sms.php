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
    fwrite(STDERR, "Login failed\n");
    exit(1);
}

function hit($kernel, $token, $uri, $method = 'GET', $json = null)
{
    $server = [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => 'Bearer '.$token,
    ];
    if ($json !== null) {
        $server['CONTENT_TYPE'] = 'application/json';
    }
    $res = $kernel->handle(Illuminate\Http\Request::create(
        $uri,
        $method,
        [],
        [],
        [],
        $server,
        $json !== null ? json_encode($json) : null
    ));

    return [$res->getStatusCode(), json_decode($res->getContent(), true)];
}

[$s, $h] = hit($kernel, $token, '/api/v1/teacher/my-class/attendance-sms/hub?subclassID=202');
echo "HUB status={$s}\n";
echo json_encode([
    'success' => $h['success'] ?? null,
    'enabled' => $h['enabled'] ?? null,
    'available' => $h['available'] ?? null,
    'schedule' => $h['schedule'] ?? null,
    'period_label' => $h['period_label'] ?? null,
    'error' => $h['error'] ?? $h['message'] ?? null,
], JSON_PRETTY_PRINT)."\n";

[$s2, $r] = hit($kernel, $token, '/api/v1/teacher/my-class/attendance-sms/recipients?subclassID=202');
echo "RECIPIENTS status={$s2}\n";
echo json_encode([
    'counts' => $r['counts'] ?? null,
    'sample' => $r['recipients'][0] ?? ($r['error'] ?? null),
], JSON_PRETTY_PRINT)."\n";

[$s3, $m] = hit($kernel, $token, '/api/v1/teacher/my-class/manage/202');
$sms = collect($m['actions'] ?? [])->firstWhere('key', 'send_attendance_sms');
echo "MANAGE widget available=".json_encode($sms['available'] ?? null)." desc=".($sms['description'] ?? '')."\n";
