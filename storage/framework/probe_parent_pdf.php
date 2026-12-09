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
        'HTTP_ACCEPT' => '*/*',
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
        'content_type' => $response->headers->get('Content-Type'),
        'content_disposition' => $response->headers->get('Content-Disposition'),
        'len' => strlen($response->getContent()),
        'preview' => substr($response->getContent(), 0, 300),
    ];
}

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => '255720030817',
    'password' => 'parent123',
    'device_name' => 'probe-parent-pdf',
]);
$b = json_decode($login['preview'], true);
// get full token
$req = Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/api/v1/auth/login',
    'HTTP_ACCEPT' => 'application/json',
    'CONTENT_TYPE' => 'application/json',
], json_encode(['username' => '255720030817', 'password' => 'parent123', 'device_name' => 'probe-parent-pdf']));
$res = $kernel->handle($req);
$token = json_decode($res->getContent(), true)['data']['token'] ?? null;

$pdf = callApi($kernel, 'GET', '/api/v1/parent/results/pdf?student=8606&exam=165&type=exam&term=first_term&year=2026', $token);
echo json_encode($pdf, JSON_PRETTY_PRINT) . "\n";
