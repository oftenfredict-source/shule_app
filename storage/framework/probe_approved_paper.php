<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$p = DB::table('exam_papers')
    ->where('status', 'approved')
    ->whereExists(function ($q) {
        $q->select(DB::raw(1))
            ->from('exam_paper_questions')
            ->whereColumn('exam_paper_questions.exam_paperID', 'exam_papers.exam_paperID');
    })
    ->orderByDesc('exam_paperID')
    ->first();

if (!$p) {
    echo "No approved paper with questions found.\n";
    $p = DB::table('exam_papers')->where('status', 'approved')->orderByDesc('exam_paperID')->first();
    echo $p ? json_encode($p, JSON_PRETTY_PRINT)."\n" : "none\n";
    exit;
}

echo json_encode($p, JSON_PRETTY_PRINT)."\n\n";
$qs = DB::table('exam_paper_questions')->where('exam_paperID', $p->exam_paperID)->orderBy('question_number')->get();
foreach ($qs as $q) {
    echo json_encode($q)."\n";
}
