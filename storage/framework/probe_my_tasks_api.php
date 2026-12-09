<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function callApi($kernel, string $method, string $uri, ?string $token = null, array $json = []): array
{
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'application/json',
        'CONTENT_TYPE' => 'application/json',
    ];
    if ($token) {
        $server['HTTP_AUTHORIZATION'] = 'Bearer '.$token;
    }
    $content = $json ? json_encode($json) : null;
    $request = Illuminate\Http\Request::create($uri, $method, [], [], [], $server, $content);
    $response = $kernel->handle($request);

    return [
        'status' => $response->getStatusCode(),
        'body' => json_decode($response->getContent(), true) ?? $response->getContent(),
    ];
}

$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => 'TTRN26120113081601',
    'password' => '123456',
    'device_name' => 'probe-my-tasks',
]);
echo "LOGIN status={$login['status']}\n";
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);
if (!$token) {
    echo json_encode($login['body'], JSON_PRETTY_PRINT)."\n";
    exit(1);
}

$hub = callApi($kernel, 'GET', '/api/v1/teacher/tasks/hub', $token);
echo "HUB status={$hub['status']}\n";
echo json_encode([
    'title' => $hub['body']['title'] ?? null,
    'stats' => $hub['body']['stats'] ?? null,
    'preview_count' => count($hub['body']['preview'] ?? []),
    'message' => $hub['body']['message'] ?? ($hub['body']['error'] ?? null),
], JSON_PRETTY_PRINT)."\n";

$list = callApi($kernel, 'GET', '/api/v1/teacher/tasks', $token);
echo "LIST status={$list['status']}\n";
$first = $list['body']['tasks'][0] ?? null;
echo json_encode([
    'counts' => $list['body']['counts'] ?? null,
    'first' => $first,
], JSON_PRETTY_PRINT)."\n";

if ($first) {
    $id = $first['session_taskID'];
    $detail = callApi($kernel, 'GET', '/api/v1/teacher/tasks/'.$id, $token);
    echo "DETAIL status={$detail['status']}\n";
    echo json_encode([
        'topic' => $detail['body']['task']['topic'] ?? null,
        'description' => $detail['body']['task']['task_description'] ?? null,
        'status' => $detail['body']['task']['status'] ?? null,
        'can_edit' => $detail['body']['task']['can_edit'] ?? null,
    ], JSON_PRETTY_PRINT)."\n";
}

$pending = callApi($kernel, 'GET', '/api/v1/teacher/tasks?status=pending', $token);
echo "PENDING status={$pending['status']} returned=".($pending['body']['counts']['returned'] ?? '?')."\n";
