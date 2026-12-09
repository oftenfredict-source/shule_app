<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode(['username' => 'TTRN26120113081601', 'password' => '123456'])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;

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

[$s1, $h] = hit($kernel, $token, '/api/v1/teacher/my-class/enroll/hub?subclassID=202');
echo "HUB status={$s1}\n";
echo json_encode([
    'title' => $h['title'] ?? null,
    'target' => $h['target_label'] ?? null,
    'tabs' => $h['tabs'] ?? null,
    'error' => $h['error'] ?? $h['message'] ?? null,
], JSON_PRETTY_PRINT)."\n";

[$s2, $c] = hit($kernel, $token, '/api/v1/teacher/my-class/enroll/candidates?subclassID=202&unenrolled_only=1');
echo "CANDIDATES status={$s2} total=".($c['total'] ?? 0).' not_enrolled='.($c['not_enrolled_count'] ?? 0)."\n";
echo json_encode($c['students'][0] ?? $c['error'] ?? $c['message'] ?? null, JSON_PRETTY_PRINT)."\n";

[$s3, $e] = hit($kernel, $token, '/api/v1/teacher/my-class/enroll/enrolled?subclassID=202');
echo "ENROLLED status={$s3} total=".($e['total'] ?? 0)."\n";
echo json_encode($e['students'][0] ?? null, JSON_PRETTY_PRINT)."\n";
