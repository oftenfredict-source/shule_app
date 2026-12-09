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
        'content_type' => $response->headers->get('Content-Type'),
        'body' => json_decode($response->getContent(), true) ?? substr($response->getContent(), 0, 80),
    ];
}

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => '255720030817',
    'password' => 'parent123',
    'device_name' => 'probe-parent-results-full',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$sheet = callApi($kernel, 'GET', '/api/v1/parent/results?student=8606&exam=165&type=exam&term=first_term&year=2026&academic_yearID=26', $token);
echo "SHEET status={$sheet['status']}\n";
$d = $sheet['body']['data'] ?? [];
$first = $d['results'][0] ?? [];
echo "COLOUR_KEY=" . json_encode($d['colour_key'] ?? null, JSON_PRETTY_PRINT) . "\n";
echo "SUMMARY=" . json_encode($first['summary'] ?? null, JSON_PRETTY_PRINT) . "\n";
echo "SUBJECTS=" . json_encode(array_map(fn ($s) => [
    'subject' => $s['subject_name'] ?? null,
    'marks' => $s['marks_display'] ?? $s['marks'] ?? null,
    'grade' => $s['grade'] ?? null,
    'remark' => $s['remark'] ?? null,
    'status_key' => $s['status_key'] ?? null,
], $first['subjects'] ?? []), JSON_PRETTY_PRINT) . "\n";

$pdf = callApi($kernel, 'GET', '/api/v1/parent/results/pdf?student=8606&exam=165&type=exam&term=first_term&year=2026', $token);
echo "PDF status={$pdf['status']} content_type={$pdf['content_type']} prefix=" . substr((string) $pdf['body'], 0, 20) . "\n";
