<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\TransportReportController;

Session::put('user_type', 'Admin');
Session::put('schoolID', 18);

$req = Request::create('/admin/transport/reports', 'GET', [
    'report' => 'daily',
    'academic_yearID' => 26,
    'date_from' => '2026-12-01',
    'date_to' => '2026-12-02',
]);
$ctrl = new TransportReportController();
$ref = new ReflectionClass($ctrl);
$m = $ref->getMethod('buildReport');
$m->setAccessible(true);
$f = $ref->getMethod('resolveFilters');
$f->setAccessible(true);
$filters = $f->invoke($ctrl, $req, 18);
$payload = $m->invoke($ctrl, 18, $filters);
echo json_encode([
    'filters' => $filters,
    'summary' => $payload['summary'],
    'daily' => $payload['daily'],
], JSON_PRETTY_PRINT);
