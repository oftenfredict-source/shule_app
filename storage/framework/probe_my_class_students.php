<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function hit($kernel, string $token, string $uri): array
{
    $res = $kernel->handle(Illuminate\Http\Request::create($uri, 'GET', [], [], [], [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => 'Bearer '.$token,
    ]));

    return [$res->getStatusCode(), json_decode($res->getContent(), true)];
}

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode([
    'username' => 'TTRN26120113081601',
    'password' => '123456',
    'device_name' => 'probe-class-students',
])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;
if (!$token) {
    fwrite(STDERR, $login->getContent()."\n");
    exit(1);
}

[$s1, $h] = hit($kernel, $token, '/api/v1/teacher/my-class/students/hub?subclassID=202');
echo "HUB status={$s1}\n";
echo json_encode([
    'title' => $h['title'] ?? null,
    'stats' => $h['statistics'] ?? null,
    'tabs' => $h['tabs'] ?? null,
    'error' => $h['error'] ?? null,
    'endpoints' => array_keys($h['endpoints'] ?? []),
], JSON_PRETTY_PRINT)."\n";

[$s2, $l] = hit($kernel, $token, '/api/v1/teacher/my-class/students?subclassID=202&enrollment_status=all&tab=active');
echo "LIST status={$s2}\n";
echo json_encode([
    'counts' => $l['counts'] ?? null,
    'first' => $l['students'][0]['full_name'] ?? null,
    'studentID' => $l['students'][0]['studentID'] ?? null,
    'actions' => $l['students'][0]['actions'] ?? null,
    'message' => $l['message'] ?? null,
    'error' => $l['error'] ?? null,
], JSON_PRETTY_PRINT)."\n";

$sid = $l['students'][0]['studentID'] ?? null;
if ($sid) {
    [$s3, $d] = hit($kernel, $token, '/api/v1/teacher/my-class/students/detail/'.$sid);
    echo "DETAIL status={$s3} success=".json_encode($d['success'] ?? null)."\n";
    echo 'detail_keys='.implode(',', array_slice(array_keys($d ?? []), 0, 15))."\n";
}
