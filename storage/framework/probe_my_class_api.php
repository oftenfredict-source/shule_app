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
    'device_name' => 'probe-my-class',
]);

echo "LOGIN status={$login['status']}\n";
$token = $login['body']['token']
    ?? ($login['body']['data']['token'] ?? null);
if (!$token) {
    echo json_encode($login['body'], JSON_PRETTY_PRINT)."\n";
    exit(1);
}

$list = callApi($kernel, 'GET', '/api/v1/teacher/my-class', $token);
echo "LIST status={$list['status']}\n";
echo json_encode([
    'view' => $list['body']['view'] ?? null,
    'count' => $list['body']['count'] ?? null,
    'message' => $list['body']['message'] ?? null,
    'first' => ($list['body']['classes'][0] ?? null),
], JSON_PRETTY_PRINT)."\n";

$subclassID = $list['body']['classes'][0]['subclassID'] ?? null;
if ($subclassID) {
    $manage = callApi($kernel, 'GET', '/api/v1/teacher/my-class/manage/'.$subclassID, $token);
    echo "MANAGE status={$manage['status']}\n";
    $actions = collect($manage['body']['actions'] ?? [])->map(fn ($a) => $a['key'].' → '.($a['label'] ?? ''))->values();
    echo json_encode([
        'title' => $manage['body']['title'] ?? null,
        'action_keys' => $actions,
        'signature' => $manage['body']['signature'] ?? null,
    ], JSON_PRETTY_PRINT)."\n";
}
