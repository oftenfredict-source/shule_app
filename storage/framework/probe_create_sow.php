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
    'device_name' => 'probe-create-sow',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$fresh = callApi($kernel, 'GET', '/api/v1/teacher/scheme-of-work/create/1585', $token);
echo "FRESH 1585 status={$fresh['status']}\n";
$d = $fresh['body']['data'] ?? [];
echo json_encode([
    'title' => $d['title'] ?? null,
    'class_subjectID' => $d['class_subjectID'] ?? null,
    'school_name' => $d['school_name'] ?? null,
    'teacher_name' => $d['teacher_name'] ?? null,
    'subject' => $d['subject'] ?? null,
    'class' => $d['class'] ?? null,
    'year' => $d['year'] ?? null,
    'allow_multiple_rows_per_month' => $d['allow_multiple_rows_per_month'] ?? null,
    'months_count' => count($d['months'] ?? []),
    'table_count' => count($d['table'] ?? []),
    'january' => $d['months'][0] ?? null,
    'submit' => $d['submit'] ?? null,
], JSON_PRETTY_PRINT)."\n";

$exists = callApi($kernel, 'GET', '/api/v1/teacher/scheme-of-work/create/1575', $token);
echo "EXISTS 1575 status={$exists['status']}\n";
echo json_encode($exists['body'], JSON_PRETTY_PRINT)."\n";
