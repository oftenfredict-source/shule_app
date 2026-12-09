<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$notes = DB::table('subject_notes')
    ->where('schoolID', 18)
    ->where('kind', 'note')
    ->get(['noteID', 'class_subjectID', 'title', 'original_filename']);

echo "School 18 notes count=" . $notes->count() . "\n";
echo json_encode($notes, JSON_PRETTY_PRINT) . "\n";
