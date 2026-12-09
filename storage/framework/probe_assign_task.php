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
    'device_name' => 'probe-assign-task',
]);
echo "LOGIN status={$login['status']}\n";
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);
if (!$token) {
    echo json_encode($login['body'], JSON_PRETTY_PRINT)."\n";
    exit(1);
}

$sess = callApi($kernel, 'GET', '/api/v1/teacher/sessions?week=0', $token);
echo "SESSIONS status={$sess['status']}\n";
$picked = null;
foreach ($sess['body']['data']['days'] ?? [] as $d) {
    foreach ($d['sessions'] ?? [] as $s) {
        echo sprintf(
            "  %s sid=%s can_assign=%s form=%s\n",
            $s['date'] ?? $d['date'] ?? '?',
            $s['session_timetableID'] ?? '?',
            !empty($s['can_assign_task']) ? '1' : '0',
            $s['assign_task_form'] ?? '-'
        );
        if (!$picked && !empty($s['can_assign_task'])) {
            $picked = $s;
        }
    }
}

if (!$picked) {
    echo "No assignable session\n";
    exit(0);
}

$formUri = '/api/v1/teacher/sessions/tasks/form?session_timetableID='
    .$picked['session_timetableID']
    .'&task_date='.urlencode($picked['date']);
$form = callApi($kernel, 'GET', $formUri, $token);
echo "FORM status={$form['status']}\n";
echo json_encode([
    'can_assign' => $form['body']['can_assign'] ?? null,
    'session' => $form['body']['session'] ?? null,
    'field_names' => array_column($form['body']['form']['fields'] ?? [], 'name'),
    'message' => $form['body']['message'] ?? ($form['body']['error'] ?? null),
], JSON_PRETTY_PRINT)."\n";

$send = callApi($kernel, 'POST', '/api/v1/teacher/sessions/tasks', $token, [
    'session_timetableID' => $picked['session_timetableID'],
    'task_date' => $picked['date'],
    'topic' => 'Assign Task API probe',
    'subtopic' => 'Mobile form',
    'task_description' => 'Created via TeacherSessionAssignTaskMobileApiController probe',
]);
echo "ASSIGN status={$send['status']}\n";
echo json_encode($send['body'], JSON_PRETTY_PRINT)."\n";
