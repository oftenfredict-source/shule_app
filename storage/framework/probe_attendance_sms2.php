<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode(['username' => 'TTRN26120113081601', 'password' => '123456'])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;

$res = $kernel->handle(Illuminate\Http\Request::create('/api/v1/teacher/my-class/manage/202', 'GET', [], [], [], [
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_AUTHORIZATION' => 'Bearer '.$token,
]));
$d = json_decode($res->getContent(), true);
$sms = null;
foreach (($d['actions'] ?? []) as $a) {
    if (($a['key'] ?? '') === 'send_attendance_sms') {
        $sms = $a;
    }
}
echo 'manage status='.$res->getStatusCode()."\n";
echo 'session schoolID after manage='.Session::get('schoolID')."\n";
echo json_encode($sms, JSON_PRETTY_PRINT)."\n";

$svc = app(App\Services\AttendanceSmsService::class);
echo 'schedule 18='.$svc->getScheduleForSchool(18).' manual='.($svc->isManualSendAllowed(18) ? 'yes' : 'no')."\n";
echo 'config='.json_encode($svc->getConfigForSchool(18))."\n";
echo 'Session school now='.\Illuminate\Support\Facades\Session::get('schoolID')."\n";
