<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

foreach (['status', 'registration_status'] as $f) {
    $col = DB::select("SHOW COLUMNS FROM students WHERE Field=?", [$f]);
    echo $f . ': ' . ($col[0]->Type ?? 'missing') . PHP_EOL;
}
echo "student statuses:\n";
foreach (DB::table('students')->select('status', DB::raw('count(*) c'))->groupBy('status')->get() as $r) {
    echo "  [{$r->status}]={$r->c}\n";
}
echo "reg statuses:\n";
foreach (DB::table('transport_student_registrations')->select('status', DB::raw('count(*) c'))->groupBy('status')->get() as $r) {
    echo "  [{$r->status}]={$r->c}\n";
}
echo "pass statuses:\n";
foreach (DB::table('transport_student_registrations')->select('pass_status', DB::raw('count(*) c'))->groupBy('pass_status')->get() as $r) {
    echo "  [{$r->pass_status}]={$r->c}\n";
}
