<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;

echo "grade_definitions table: ".(Schema::hasTable('grade_definitions') ? 'YES' : 'no')."\n";
if (Schema::hasTable('grade_definitions')) {
    echo "cols: ".implode(', ', Schema::getColumnListing('grade_definitions'))."\n";
}

$classes = DB::table('classes')->where('schoolID', $schoolID)->get(['classID','class_name']);
echo "\nClasses:\n";
foreach ($classes as $c) {
    $gCount = 0;
    if (Schema::hasTable('grade_definitions')) {
        $gCount = DB::table('grade_definitions')->where('classID', $c->classID)->count();
    }
    echo "  #{$c->classID} {$c->class_name} grade_defs={$gCount}\n";
}

if (Schema::hasTable('grade_definitions')) {
    echo "\nSample grade_definitions for school classes:\n";
    $classIds = $classes->pluck('classID')->all();
    $defs = DB::table('grade_definitions')->whereIn('classID', $classIds)->orderBy('classID')->orderBy('first')->get();
    if ($defs->isEmpty()) {
        echo "  (none)\n";
    }
    foreach ($defs as $d) {
        echo '  '.json_encode($d)."\n";
    }
}

echo "\nResults with grades (exam 165/166):\n";
$rows = DB::table('results')
    ->whereIn('examID', [165, 166])
    ->select('examID', 'class_subjectID', 'marks', 'grade', 'remark', DB::raw('COUNT(*) as c'))
    ->groupBy('examID', 'class_subjectID', 'marks', 'grade', 'remark')
    ->limit(40)
    ->get();
foreach ($rows as $r) {
    echo '  '.json_encode($r)."\n";
}

$sample = DB::table('results')->whereIn('examID', [165, 166])->orderByDesc('resultID')->limit(10)->get(['resultID','examID','class_subjectID','studentID','marks','grade','remark']);
echo "\nLatest result rows:\n";
foreach ($sample as $s) {
    echo '  '.json_encode($s)."\n";
}

// Any global/school grade tables?
foreach (['grades', 'school_grades', 'grading_systems', 'grade_scales'] as $t) {
    echo "\n{$t}: ".(Schema::hasTable($t) ? 'YES cols='.implode(',', Schema::getColumnListing($t)) : 'no')."\n";
}
