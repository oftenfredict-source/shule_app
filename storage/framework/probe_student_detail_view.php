<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode(['username' => 'TTRN26120113081601', 'password' => '123456'])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;

$list = $kernel->handle(Illuminate\Http\Request::create(
    '/api/v1/teacher/my-class/students?subclassID=202&tab=active',
    'GET',
    [],
    [],
    [],
    ['HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer '.$token]
));
$sid = json_decode($list->getContent(), true)['students'][0]['studentID'] ?? null;

$detail = $kernel->handle(Illuminate\Http\Request::create(
    '/api/v1/teacher/my-class/students/detail/'.$sid,
    'GET',
    [],
    [],
    [],
    ['HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer '.$token]
));
$d = json_decode($detail->getContent(), true);
echo "detail_status={$detail->getStatusCode()}\n";
echo json_encode([
    'title' => $d['title'] ?? null,
    'tabs' => array_keys($d['tabs'] ?? []),
    'sections' => array_column($d['sections'] ?? [], 'key'),
    'health' => $d['health'] ?? null,
    'student_keys' => array_keys($d['student'] ?? []),
    'years' => count($d['academic']['years'] ?? []),
    'widgets' => array_column($d['academic']['widgets'] ?? [], 'key'),
    'name' => $d['student']['full_name'] ?? null,
], JSON_PRETTY_PRINT)."\n";

$years = $kernel->handle(Illuminate\Http\Request::create(
    '/api/v1/teacher/my-class/students/detail/'.$sid.'/academic/years',
    'GET',
    [],
    [],
    [],
    ['HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer '.$token]
));
$y = json_decode($years->getContent(), true);
echo "years_status={$years->getStatusCode()} success=".json_encode($y['success'] ?? null).' count='.count($y['years'] ?? [])."\n";

$yearId = $d['academic']['selected_academic_year_id'] ?? ($y['years'][0]['academic_yearID'] ?? null);
if ($yearId) {
    $class = $kernel->handle(Illuminate\Http\Request::create(
        '/api/v1/teacher/my-class/students/detail/'.$sid.'/academic/class?academic_year_id='.$yearId,
        'GET',
        [],
        [],
        [],
        ['HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer '.$token]
    ));
    $c = json_decode($class->getContent(), true);
    echo "class_status={$class->getStatusCode()} keys=".implode(',', array_slice(array_keys($c ?? []), 0, 10))."\n";
}
