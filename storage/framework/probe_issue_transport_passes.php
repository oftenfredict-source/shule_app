<?php

/**
 * Issue Transport PASSes for Active demo registrations that have Active pass_status
 * or need codes. Run: php storage/framework/probe_issue_transport_passes.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\TransportStudentRegistration;

$schoolID = 18;
$summaryFile = __DIR__ . '/transport_demo_school.json';
if (is_file($summaryFile)) {
    $summary = json_decode(file_get_contents($summaryFile), true);
    if (!empty($summary['schoolID'])) {
        $schoolID = (int) $summary['schoolID'];
    }
}

$year = AcademicYear::where('schoolID', $schoolID)
    ->orderByDesc('is_current')
    ->orderByDesc('year')
    ->first();

$rows = TransportStudentRegistration::where('schoolID', $schoolID)
    ->where('academic_yearID', $year->academic_yearID)
    ->where('status', 'Active')
    ->orderBy('id')
    ->get();

$issued = 0;
foreach ($rows as $i => $row) {
    // Issue for first 8 active registrations (mix already Active pass)
    if ($i >= 8) {
        break;
    }
    $row->ensurePassCode();
    $row->update([
        'pass_status' => 'Active',
        'pass_issued_at' => $row->pass_issued_at ?: now()->subDays(2),
        'pass_activated_at' => now()->subDay(),
        'pass_revoked_at' => null,
    ]);
    $issued++;
    echo 'pass=' . $row->fresh()->pass_code . '|student=' . $row->studentID . "\n";
}

echo "issued={$issued}\n";
echo "ok\n";
