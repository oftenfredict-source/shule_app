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
    'device_name' => 'probe-parent-report',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$hub = callApi($kernel, 'GET', '/api/v1/parent/reports/hub', $token);
echo "HUB status={$hub['status']} cards=" . count($hub['body']['data']['report_cards'] ?? []) . "\n";

$rep = callApi($kernel, 'GET', '/api/v1/parent/reports?student=8606&term=first_term&year=2026', $token);
echo "REPORT status={$rep['status']}\n";
echo "SUMMARY=" . json_encode($rep['body']['data']['summary'] ?? null, JSON_PRETTY_PRINT) . "\n";
echo "DATES closing=" . ($rep['body']['data']['school_closing_date'] ?? 'null') . " opening=" . ($rep['body']['data']['school_opening_date'] ?? 'null') . "\n";
echo "SUBJECTS_COUNT=" . count($rep['body']['data']['subjects'] ?? []) . "\n";
