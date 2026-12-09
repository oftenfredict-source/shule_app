<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use App\Models\Student;
use App\Models\Subclass;
use Illuminate\Support\Facades\DB;

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode([
    'username' => 'TTRN26120113081601',
    'password' => '123456',
])));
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

$student = Student::with('subclass')->find($sid);
echo json_encode([
    'studentID' => $sid,
    'student_subclassID' => $student->subclassID ?? null,
    'subclass_teacherID' => $student->subclass->teacherID ?? null,
    'asha_teacherID' => 10001,
    'stream_202_teacher' => Subclass::find(202)?->teacherID,
], JSON_PRETTY_PRINT)."\n";

$edit = $kernel->handle(Illuminate\Http\Request::create(
    '/api/v1/teacher/my-class/students/edit/'.$sid,
    'GET',
    [],
    [],
    [],
    ['HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer '.$token]
));
echo "edit_status={$edit->getStatusCode()} body=".$edit->getContent()."\n\n";

$pdf = $kernel->handle(Illuminate\Http\Request::create(
    '/api/v1/teacher/my-class/students/export/pdf?subclassID=202',
    'GET',
    [],
    [],
    [],
    ['HTTP_ACCEPT' => 'application/pdf', 'HTTP_AUTHORIZATION' => 'Bearer '.$token]
));
echo "pdf_status={$pdf->getStatusCode()} type=".$pdf->headers->get('Content-Type')." body=".substr($pdf->getContent(), 0, 300)."\n";
