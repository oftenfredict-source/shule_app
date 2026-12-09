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
        'body' => json_decode($response->getContent(), true) ?? $response->getContent(),
    ];
}

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => '255720030817',
    'password' => 'parent123',
    'device_name' => 'probe-pp-detail',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$s = callApi($kernel, 'GET', '/api/v1/parent/past-papers/students/8606/subjects', $token);
echo "SUBJECTS status={$s['status']}\n" . substr(json_encode($s['body'], JSON_PRETTY_PRINT), 0, 1200) . "\n";

$l = callApi($kernel, 'GET', '/api/v1/parent/past-papers/students/8606/subjects/1573', $token);
echo "LIST status={$l['status']}\n" . substr(json_encode($l['body'], JSON_PRETTY_PRINT), 0, 1200) . "\n";
