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
    $body = $response->getContent();
    $decoded = json_decode($body, true);

    return [
        'status' => $response->getStatusCode(),
        'body' => $decoded ?? $body,
    ];
}

$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => 'TTRN26120113081601',
    'password' => '123456',
    'device_name' => 'probe-incidents',
]);

echo "LOGIN status={$login['status']}\n";
$token = $login['body']['token']
    ?? ($login['body']['data']['token'] ?? null);
if (!$token) {
    echo json_encode($login['body'], JSON_PRETTY_PRINT)."\n";
    exit(1);
}

$hub = callApi($kernel, 'GET', '/api/v1/teacher/incidents/hub', $token);
echo "HUB status={$hub['status']}\n";
echo json_encode([
    'title' => $hub['body']['title'] ?? null,
    'type' => $hub['body']['type'] ?? null,
    'stats' => $hub['body']['stats'] ?? null,
    'sections' => array_keys($hub['body']['sections'] ?? []),
    'preview_count' => count($hub['body']['preview'] ?? []),
    'message' => $hub['body']['message'] ?? ($hub['body']['error'] ?? null),
], JSON_PRETTY_PRINT)."\n";

$list = callApi($kernel, 'GET', '/api/v1/teacher/incidents?section=view', $token);
echo "LIST status={$list['status']}\n";
echo json_encode([
    'stats' => $list['body']['stats'] ?? null,
    'count' => $list['body']['counts']['total_returned'] ?? null,
    'first' => ($list['body']['items'][0] ?? null),
], JSON_PRETTY_PRINT)."\n";

$send = callApi($kernel, 'POST', '/api/v1/teacher/incidents', $token, [
    'message' => 'Probe incident '.date('Y-m-d H:i:s'),
]);
echo "SEND status={$send['status']}\n";
echo json_encode([
    'success' => $send['body']['success'] ?? null,
    'type' => $send['body']['type'] ?? null,
    'item' => $send['body']['item'] ?? null,
    'message' => $send['body']['message'] ?? ($send['body']['error'] ?? null),
], JSON_PRETTY_PRINT)."\n";

$feedbackID = $send['body']['item']['feedbackID'] ?? null;
if ($feedbackID) {
    $detail = callApi($kernel, 'GET', '/api/v1/teacher/incidents/'.$feedbackID, $token);
    echo "DETAIL status={$detail['status']}\n";
    echo json_encode($detail['body']['item'] ?? $detail['body'], JSON_PRETTY_PRINT)."\n";
}

$sug = callApi($kernel, 'GET', '/api/v1/teacher/suggestions/hub', $token);
echo "SUGGESTIONS HUB status={$sug['status']} type=".($sug['body']['type'] ?? '?')."\n";
