<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\RateLimiter;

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
        'body' => json_decode($response->getContent(), true) ?? substr($response->getContent(), 0, 200),
    ];
}

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => '255744152323',
    'password' => 'watchman123',
    'device_name' => 'probe-watchman-api',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);
echo "LOGIN status={$login['status']} role=" . ($login['body']['data']['role'] ?? $login['body']['role'] ?? '?') . "\n";

foreach (['/api/v1/watchman/dashboard', '/api/v1/watchman/profile', '/api/v1/watchman/visitors'] as $ep) {
    $res = callApi($kernel, 'GET', $ep, $token);
    echo "{$ep} status={$res['status']} success=" . (($res['body']['success'] ?? false) ? 'YES' : 'NO') . "\n";
    if ($res['status'] >= 400) {
        echo "  " . json_encode($res['body']) . "\n";
    }
}
