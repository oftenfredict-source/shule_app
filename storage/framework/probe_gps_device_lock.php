<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$s = app(App\Services\GpsStaffAttendanceService::class);

$school = App\Models\School::query()->orderBy('schoolID')->first();
$teacher = App\Models\Teacher::where('schoolID', $school->schoolID)->where('status', 'Active')->first();

App\Models\SchoolGpsAttendanceSetting::forSchool((int) $school->schoolID)->update([
    'latitude' => -6.1630,
    'longitude' => 35.7516,
    'radius_meters' => 150,
    'is_enabled' => true,
    'reject_mock_location' => true,
]);

// Reset lock for clean probe
$lock = App\Models\GpsAttendanceDeviceLock::forPerson((int) $school->schoolID, 'teacher', (int) $teacher->id);
$lock->update([
    'is_locked' => false,
    'device_key' => null,
    'device_name' => null,
]);

// Clear today's attendance so check-in can succeed
App\Models\TeacherFingerprintAttendance::where('teacherID', $teacher->id)
    ->whereDate('attendance_date', now()->toDateString())
    ->delete();

$phoneA = 'probe-phone-AAAA-1111';
$phoneB = 'probe-phone-BBBB-2222';

$r1 = $s->processPunch(
    (int) $school->schoolID, 'teacher', (int) $teacher->id, 'check_in',
    -6.16305, 35.75165, 5.0, false, (string) Illuminate\Support\Str::uuid(),
    null, 'probe A', false, $phoneA, 'Phone A'
);
echo "bind A: success=" . ($r1['success'] ? '1' : '0') . " msg=" . $r1['message'] . PHP_EOL;

$r2 = $s->processPunch(
    (int) $school->schoolID, 'teacher', (int) $teacher->id, 'check_out',
    -6.16305, 35.75165, 5.0, false, (string) Illuminate\Support\Str::uuid(),
    null, 'probe B mismatch', false, $phoneB, 'Phone B'
);
echo "phone B blocked: success=" . ($r2['success'] ? '1' : '0') . " http=" . $r2['http'] . " msg=" . $r2['message'] . PHP_EOL;

$s->unlockDevice(
    App\Models\GpsAttendanceDeviceLock::forPerson((int) $school->schoolID, 'teacher', (int) $teacher->id),
    1,
    'probe unlock'
);
echo "unlocked" . PHP_EOL;

App\Models\TeacherFingerprintAttendance::where('teacherID', $teacher->id)
    ->whereDate('attendance_date', now()->toDateString())
    ->delete();

$r3 = $s->processPunch(
    (int) $school->schoolID, 'teacher', (int) $teacher->id, 'check_in',
    -6.16305, 35.75165, 5.0, false, (string) Illuminate\Support\Str::uuid(),
    null, 'probe B after unlock', false, $phoneB, 'Phone B'
);
echo "phone B after unlock: success=" . ($r3['success'] ? '1' : '0') . " msg=" . $r3['message'] . PHP_EOL;
