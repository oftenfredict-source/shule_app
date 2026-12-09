<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\GpsAttendanceDeviceLock;
use App\Models\GpsStaffAttendanceLog;
use App\Models\Teacher;
use App\Models\TeacherFingerprintAttendance;

$teacher = Teacher::where('employee_number', 'TTRN26120113081601')->first()
    ?: Teacher::where('first_name', 'Asha')->where('last_name', 'Mwangi')->where('schoolID', 18)->first();

if (!$teacher) {
    echo "Teacher Asha not found\n";
    exit(1);
}

$id = (int) $teacher->id;
echo "teacher={$teacher->first_name} {$teacher->last_name} id={$id} school={$teacher->schoolID}\n";

$fpBefore = TeacherFingerprintAttendance::where('teacherID', $id)->count();
$gpsBefore = GpsStaffAttendanceLog::where('person_type', 'teacher')->where('person_id', $id)->count();
$lockBefore = GpsAttendanceDeviceLock::where('person_type', 'teacher')->where('person_id', $id)->count();

$fpDeleted = TeacherFingerprintAttendance::where('teacherID', $id)->delete();
$gpsDeleted = GpsStaffAttendanceLog::where('person_type', 'teacher')->where('person_id', $id)->delete();
$lockDeleted = GpsAttendanceDeviceLock::where('person_type', 'teacher')->where('person_id', $id)->delete();

echo "deleted fingerprint={$fpDeleted} (had {$fpBefore})\n";
echo "deleted gps_logs={$gpsDeleted} (had {$gpsBefore})\n";
echo "deleted device_locks={$lockDeleted} (had {$lockBefore})\n";
echo "done\n";
