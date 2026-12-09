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

function hit($kernel, $token, $uri, $method = 'GET', $json = null)
{
    $server = [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_AUTHORIZATION' => 'Bearer '.$token,
    ];
    if ($json !== null) {
        $server['CONTENT_TYPE'] = 'application/json';
    }
    $res = $kernel->handle(Illuminate\Http\Request::create(
        $uri,
        $method,
        [],
        [],
        [],
        $server,
        $json !== null ? json_encode($json) : null
    ));

    return [$res->getStatusCode(), json_decode($res->getContent(), true)];
}

[$s, $h] = hit($kernel, $token, '/api/v1/teacher/my-class/parents/hub?subclassID=202');
echo "HUB status={$s} total=".($h['total'] ?? 0)." title=".($h['title'] ?? '')."\n";
echo json_encode([
    'class' => $h['class']['display_name'] ?? null,
    'preview' => $h['parents_preview'][0]['full_name'] ?? null,
    'error' => $h['error'] ?? $h['message'] ?? null,
], JSON_PRETTY_PRINT)."\n";

[$s2, $l] = hit($kernel, $token, '/api/v1/teacher/my-class/parents?subclassID=202');
echo "LIST status={$s2} counts=".json_encode($l['counts'] ?? null)."\n";
$sample = $l['parents'][0] ?? null;
echo json_encode($sample, JSON_PRETTY_PRINT)."\n";

$parentID = $sample['parentID'] ?? null;
if ($parentID) {
    [$s3, $d] = hit($kernel, $token, '/api/v1/teacher/my-class/parents/detail/'.$parentID);
    echo "DETAIL status={$s3} students=".count($d['parent']['students'] ?? [])." name=".($d['parent']['full_name'] ?? '')."\n";

    [$s4, $e] = hit($kernel, $token, '/api/v1/teacher/my-class/parents/edit/'.$parentID);
    echo "EDIT status={$s4} sections=".count($e['form_sections'] ?? [])." required=".json_encode($e['update']['required'] ?? null)."\n";
}

[$s5, $p] = hit($kernel, $token, '/api/v1/teacher/my-class/parents/export/pdf?subclassID=202');
echo "PDF status={$s5} total=".($p['total'] ?? count($p['parents'] ?? []))." subclass=".($p['subclassName'] ?? '')."\n";

[$s6, $m] = hit($kernel, $token, '/api/v1/teacher/my-class/manage/202');
$widget = null;
foreach (($m['actions'] ?? []) as $a) {
    if (($a['key'] ?? '') === 'view_parents') {
        $widget = $a;
    }
}
echo "MANAGE parents hub=".($widget['endpoints']['hub'] ?? 'missing')."\n";
