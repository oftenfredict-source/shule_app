<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$s = app(App\Services\GpsStaffAttendanceService::class);
$schoolID = 18;
$teacher = App\Models\Teacher::where('schoolID', $schoolID)->where('status', 'Active')->orderBy('id')->first();

$schedule = $s->schedulePayload($schoolID);
echo "schedule=" . json_encode($schedule, JSON_PRETTY_PRINT) . PHP_EOL;

// Seed a forgot-checkout day (yesterday)
$yesterday = now()->subDay()->toDateString();
App\Models\TeacherFingerprintAttendance::updateOrCreate(
    ['teacherID' => $teacher->id, 'attendance_date' => $yesterday],
    [
        'user_id' => (string) $teacher->id,
        'user_name' => 'Probe',
        'enroll_id' => (string) $teacher->id,
        'check_in_time' => $yesterday . ' 08:05:00',
        'check_out_time' => null,
        'status' => '0',
        'verify_mode' => 'GPS',
        'device_ip' => 'mobile-gps',
    ]
);

$closed = $s->autoCloseForgottenCheckouts('teacher', (int) $teacher->id, now()->toDateString(), '15:00:00');
echo "auto_closed=" . json_encode($closed) . PHP_EOL;

$hist = $s->historyPayload($schoolID, 'teacher', (int) $teacher->id, 'range', null, null, null, $yesterday, now()->toDateString());
echo "history_count=" . count($hist['records']) . " summary=" . json_encode($hist['summary']) . PHP_EOL;

// Weekend punch should fail
$sat = now()->next(Carbon\Carbon::SATURDAY)->setTime(8, 0);
$out = $s->processPunch(
    $schoolID, 'teacher', (int) $teacher->id, 'check_in',
    -3.3523, 37.3372, 5, false, (string) Illuminate\Support\Str::uuid(),
    $sat, 'probe', false, 'probe-device-key-9999', 'ProbePhone'
);
echo "weekend_punch success=" . ($out['success'] ? '1' : '0') . " msg=" . $out['message'] . PHP_EOL;
