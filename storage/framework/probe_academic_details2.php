<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$login = $kernel->handle(Illuminate\Http\Request::create('/api/v1/auth/login', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], json_encode(['username' => 'TTRN26120113081601', 'password' => '123456'])));
$token = json_decode($login->getContent(), true)['data']['token'] ?? null;

function hit($kernel, $token, $uri)
{
    $res = $kernel->handle(Illuminate\Http\Request::create($uri, 'GET', [], [], [], [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => 'Bearer '.$token,
    ]));
    return [$res->getStatusCode(), json_decode($res->getContent(), true)];
}

$id = 758553780; // Daniel — students.subclassID null, enrolled in 202
$year = 26;

[$s, $hub] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic");
echo "HUB status={$s} title=".($hub['title'] ?? '')." year=".($hub['academic']['selected_academic_year_id'] ?? '')." widgets=".count($hub['academic']['widgets'] ?? [])."\n";

[$s, $c] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/class?academic_year_id={$year}");
echo "CLASS status={$s} ".json_encode($c['classes'] ?? $c)."\n";
$classId = $c['classes'][0]['class_id'] ?? null;

[$s, $sc] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/subclasses?academic_year_id={$year}&class_id={$classId}");
echo "SUBCLASSES status={$s} ".json_encode($sc['subclasses'] ?? $sc)."\n";

[$s, $terms] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/terms?academic_year_id={$year}");
echo "TERMS status={$s} ".json_encode($terms['terms'] ?? $terms)."\n";
$term = $terms['terms'][0]['term'] ?? 'first_term';

[$s, $ex] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/exams?academic_year_id={$year}&term_id={$term}");
echo "EXAMS(term_id) status={$s} count=".count($ex['exams'] ?? [])." ".json_encode($ex['exams'][0] ?? $ex)."\n";
$examId = $ex['exams'][0]['exam_id'] ?? null;

if ($examId) {
    [$s, $res] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/exam-results?academic_year_id={$year}&exam_id={$examId}&term={$term}");
    echo "EXAM-RESULTS status={$s} count=".($res['count'] ?? 'n/a')." position=".($res['position'] ?? 'null')."\n";
    echo substr(json_encode($res, JSON_PRETTY_PRINT), 0, 900)."\n";
}

[$s, $tr] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/term-report?academic_year_id={$year}&term={$term}");
echo "TERM-REPORT status={$s} avg=".($tr['overall_average'] ?? 'n/a')." grade=".($tr['overall_grade'] ?? '')."\n";

[$s, $att] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/attendance?academic_year_id={$year}");
echo "ATTENDANCE status={$s} count=".($att['count'] ?? count($att['attendance'] ?? []))."\n";

[$s, $pay] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/payments?academic_year_id={$year}");
echo "PAYMENTS status={$s} count=".($pay['count'] ?? count($pay['payments'] ?? []))."\n";

[$s, $debt] = hit($kernel, $token, "/api/v1/teacher/my-class/students/detail/{$id}/academic/debts?academic_year_id={$year}");
echo "DEBTS status={$s} total=".($debt['total_debt'] ?? 'n/a')." count=".($debt['count'] ?? count($debt['debts'] ?? []))."\n";
