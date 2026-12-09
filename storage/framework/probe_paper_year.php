<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\SelectedAcademicYearService;
use Illuminate\Support\Facades\DB;

$selected = app(SelectedAcademicYearService::class)->selectedYearIds(3);
echo 'selectedYearIds=' . json_encode($selected) . "\n";

$exam = DB::table('examinations')->where('examID', 86)->first();
echo 'exam86=' . json_encode($exam) . "\n";
