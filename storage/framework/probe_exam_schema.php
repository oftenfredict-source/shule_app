<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;

echo "examinations cols:\n  ".implode("\n  ", Schema::getColumnListing('examinations'))."\n\n";

$exam = DB::table('examinations')->where('examID', 165)->first();
echo "Exam 165:\n".json_encode($exam, JSON_PRETTY_PRINT)."\n\n";

$related = [
    'exam_classes',
    'examination_classes',
    'exam_participating_classes',
    'exam_class',
    'exam_subclasses',
    'terms',
];
foreach ($related as $t) {
    echo $t.': '.(Schema::hasTable($t) ? 'YES' : 'no')."\n";
    if (Schema::hasTable($t)) {
        echo '  cols: '.implode(', ', Schema::getColumnListing($t))."\n";
        if (str_contains($t, 'exam')) {
            $n = DB::table($t)->where('examID', 165)->count();
            echo "  rows for exam 165: {$n}\n";
            $rows = DB::table($t)->where('examID', 165)->limit(5)->get();
            foreach ($rows as $r) echo '    '.json_encode($r)."\n";
        }
    }
}

echo "\nClasses school {$schoolID}:\n";
foreach (DB::table('classes')->where('schoolID', $schoolID)->get(['classID','class_name']) as $c) {
    echo "  #{$c->classID} {$c->class_name}\n";
}

echo "\nTerms:\n";
foreach (DB::table('terms')->where('schoolID', $schoolID)->get() as $t) {
    echo '  '.json_encode($t)."\n";
}

echo "\nAcademic years:\n";
foreach (DB::table('academic_years')->where('schoolID', $schoolID)->get() as $y) {
    echo '  '.json_encode($y)."\n";
}
