<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode(['username' => 'TTRN26120113081601', 'password' => '123456'])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;
if (!$token) {
    fwrite(STDERR, "Login failed\n");
    exit(1);
}

$date = date('Y-m-d');

function hit($kernel, $token, $uri)
{
    $res = $kernel->handle(Illuminate\Http\Request::create($uri, 'GET', [], [], [], [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => 'Bearer '.$token,
    ]));

    return [$res->getStatusCode(), json_decode($res->getContent(), true)];
}

[$s1, $r] = hit($kernel, $token, '/api/v1/teacher/duty-book/report?date='.$date);
echo "REPORT status={$s1} sick_count=".($r['sick_students_count'] ?? 'n/a')." auto_fill=".json_encode($r['sick_students_auto_fill'] ?? null)."\n";
echo "list_value=\n".($r['sick_students_list_value'] ?? '')."\n\n";

[$s2, $s] = hit($kernel, $token, '/api/v1/teacher/duty-book/sick-students?date='.$date);
echo "SICK status={$s2} count=".($s['count'] ?? 0)." message=".($s['message'] ?? '')."\n";
echo json_encode($s['students'] ?? $s, JSON_PRETTY_PRINT)."\n";
