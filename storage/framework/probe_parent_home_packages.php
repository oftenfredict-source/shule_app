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
    'device_name' => 'probe-hp-flow',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$s1 = callApi($kernel, 'GET', '/api/v1/parent/home-packages', $token);
echo "STEP1 holidays status={$s1['status']} count=" . count($s1['body']['data']['holidays'] ?? []) . "\n";

$s2 = callApi($kernel, 'GET', '/api/v1/parent/home-packages/holidays/13', $token);
echo "STEP2 holiday+children status={$s2['status']} students=" . count($s2['body']['students'] ?? []) . "\n";

$s3 = callApi($kernel, 'GET', '/api/v1/parent/home-packages/holidays/13/students/8606/subjects', $token);
echo "STEP3 subjects status={$s3['status']} count=" . count($s3['body']['subjects'] ?? []) . "\n";
foreach ($s3['body']['subjects'] ?? [] as $sub) {
    echo "  {$sub['package_count']} | {$sub['subject_name']} | {$sub['teacher_name']} (csID={$sub['class_subjectID']})\n";
}

$s4 = callApi($kernel, 'GET', '/api/v1/parent/home-packages/holidays/13/students/8606/subjects/1575', $token);
echo "STEP4 subject packages status={$s4['status']} count=" . ($s4['body']['package_count'] ?? 0) . "\n";
