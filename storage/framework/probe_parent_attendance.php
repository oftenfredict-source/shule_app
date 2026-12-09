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
    'device_name' => 'probe-parent-att',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$ov = callApi($kernel, 'GET', '/api/v1/parent/attendance/overview?month=12&year=2026', $token);
echo "OVERVIEW status={$ov['status']}\n" . substr(json_encode($ov['body']['data'] ?? $ov['body'], JSON_PRETTY_PRINT), 0, 900) . "\n";

$cal = callApi($kernel, 'GET', '/api/v1/parent/attendance/students/8606?month=12&year=2026', $token);
echo "CALENDAR status={$cal['status']} days=" . count($cal['body']['data']['days'] ?? []) . "\n";
echo "STATS=" . json_encode($cal['body']['data']['stats'] ?? null) . "\n";
echo "SAMPLE_DAY=" . json_encode($cal['body']['data']['days'][0] ?? null) . "\n";
