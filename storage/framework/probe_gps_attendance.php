<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$s = app(App\Services\GpsStaffAttendanceService::class);
$d = $s->distanceMeters(-6.1630, 35.7516, -6.1631, 35.7517);
echo "distance_m=" . round($d, 1) . PHP_EOL;

$school = App\Models\School::query()->orderBy('schoolID')->first();
if (!$school) {
    echo "no school\n";
    exit(0);
}

$settings = App\Models\SchoolGpsAttendanceSetting::forSchool((int) $school->schoolID);
$settings->update([
    'latitude' => -6.1630,
    'longitude' => 35.7516,
    'radius_meters' => 150,
    'is_enabled' => true,
    'reject_mock_location' => true,
]);
echo "settings ready schoolID={$school->schoolID}\n";

$teacher = App\Models\Teacher::where('schoolID', $school->schoolID)->where('status', 'Active')->first();
if (!$teacher) {
    echo "no teacher\n";
    exit(0);
}

$out = $s->processPunch(
    (int) $school->schoolID,
    'teacher',
    (int) $teacher->id,
    'check_in',
    -6.16305,
    35.75165,
    8.0,
    false,
    (string) Illuminate\Support\Str::uuid(),
    null,
    'probe-script',
    false
);
echo json_encode($out, JSON_PRETTY_PRINT) . PHP_EOL;

$out2 = $s->processPunch(
    (int) $school->schoolID,
    'teacher',
    (int) $teacher->id,
    'check_in',
    -6.1700,
    35.7600,
    8.0,
    false,
    (string) Illuminate\Support\Str::uuid(),
    null,
    'probe-outside',
    false
);
echo "outside: " . ($out2['message'] ?? '') . PHP_EOL;
