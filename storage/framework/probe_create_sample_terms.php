<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\Term;

$schoolID = 18;
$year = AcademicYear::where('schoolID', $schoolID)->where('academic_yearID', 26)->first();
if (!$year) {
    echo json_encode(['error' => 'year missing']);
    exit(1);
}

$y = (int) $year->year;
$samples = [
    ['term_number' => 1, 'term_name' => 'Term 1', 'start' => "{$y}-01-01", 'end' => "{$y}-04-30"],
    ['term_number' => 2, 'term_name' => 'Term 2', 'start' => "{$y}-05-01", 'end' => "{$y}-06-30"],
    ['term_number' => 3, 'term_name' => 'Term 3', 'start' => "{$y}-07-01", 'end' => "{$y}-09-30"],
    ['term_number' => 4, 'term_name' => 'Term 4', 'start' => "{$y}-10-01", 'end' => "{$y}-12-31"],
];

$created = 0;
foreach ($samples as $sample) {
    $exists = Term::where('schoolID', $schoolID)
        ->where('year', $y)
        ->where('term_number', $sample['term_number'])
        ->exists();
    if ($exists) {
        continue;
    }
    Term::create([
        'academic_yearID' => $year->academic_yearID,
        'schoolID' => $schoolID,
        'term_name' => $sample['term_name'],
        'term_number' => $sample['term_number'],
        'year' => $y,
        'start_date' => $sample['start'],
        'end_date' => $sample['end'],
        'status' => 'Active',
        'notes' => 'Sample term from Fee Installments',
    ]);
    $created++;
}

$terms = Term::where('schoolID', $schoolID)
    ->where('academic_yearID', 26)
    ->orderBy('term_number')
    ->get(['termID', 'term_name', 'term_number', 'start_date', 'end_date', 'notes']);

echo json_encode(['created' => $created, 'terms' => $terms], JSON_PRETTY_PRINT);
