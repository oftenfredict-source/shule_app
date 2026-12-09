<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\DutySickStudentsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;
$date = Carbon::today()->toDateString();

$students = DB::table('student_enrollments as e')
    ->join('students as s', 's.studentID', '=', 'e.studentID')
    ->where('e.status', 'Active')
    ->where('s.schoolID', $schoolID)
    ->select('s.studentID', 's.first_name', 's.last_name', 's.parentID', 'e.subclassID', 'e.enrollmentID')
    ->orderBy('s.studentID')
    ->limit(3)
    ->get();

if ($students->count() < 2) {
    fwrite(STDERR, "Need at least 2 enrolled students\n");
    exit(1);
}

$a = $students[0];
$b = $students[1];

// 1) Attendance Sick mark
$attExists = DB::table('attendances')
    ->where('schoolID', $schoolID)
    ->where('studentID', $a->studentID)
    ->whereDate('attendance_date', $date)
    ->exists();

if (!$attExists) {
    $row = [
        'schoolID' => $schoolID,
        'subclassID' => $a->subclassID,
        'studentID' => $a->studentID,
        'teacherID' => 10001,
        'attendance_date' => $date,
        'checkin_time' => $date.' 09:15:00',
        'checkout_time' => null,
        'status' => 'Sick',
        'remark' => 'Fever / headache',
        'created_at' => now(),
        'updated_at' => now(),
    ];
    if (Schema::hasColumn('attendances', 'enrollmentID')) {
        $row['enrollmentID'] = $a->enrollmentID;
    }
    DB::table('attendances')->insert($row);
    echo "Inserted attendance Sick for {$a->first_name}\n";
} else {
    DB::table('attendances')
        ->where('schoolID', $schoolID)
        ->where('studentID', $a->studentID)
        ->whereDate('attendance_date', $date)
        ->update([
            'status' => 'Sick',
            'remark' => 'Fever / headache',
            'checkin_time' => $date.' 09:15:00',
            'updated_at' => now(),
        ]);
    echo "Updated attendance Sick for {$a->first_name}\n";
}

// 2) Approved medical student_permission covering today
$parentRequester = $b->parentID ?: 1;
$permExists = DB::table('student_permissions')
    ->where('schoolID', $schoolID)
    ->where('student_id', $b->studentID)
    ->whereDate('start_date', '<=', $date)
    ->whereDate('end_date', '>=', $date)
    ->whereRaw('LOWER(reason_type) = ?', ['medical'])
    ->exists();

if (!$permExists) {
    $perm = [
        'schoolID' => $schoolID,
        'student_id' => $b->studentID,
        'requester_id' => $parentRequester,
        'requester_type' => 'parent',
        'time_mode' => 'days',
        'days_count' => 1,
        'start_date' => $date,
        'end_date' => $date,
        'start_date_hours' => null,
        'start_time' => null,
        'end_time' => null,
        'reason_type' => 'medical',
        'reason_description' => 'Malaria treatment (clinic)',
        'attachment' => null,
        'status' => 'approved',
        'hod_status' => 'approved',
        'principal_status' => 'approved',
        'final_status' => 'approved',
        'current_approval_order' => 0,
        'is_chain_completed' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ];
    if (Schema::hasColumn('student_permissions', 'enrollmentID')) {
        $perm['enrollmentID'] = $b->enrollmentID;
    }
    if (Schema::hasColumn('student_permissions', 'is_read_by_parent')) {
        $perm['is_read_by_parent'] = 1;
    }
    DB::table('student_permissions')->insert($perm);
    echo "Inserted medical permission for {$b->first_name}\n";
} else {
    echo "Medical permission already exists for {$b->first_name}\n";
}

$payload = app(DutySickStudentsService::class)->forSchoolDate($schoolID, $date);
echo json_encode([
    'date' => $payload['date'],
    'count' => $payload['count'],
    'sources' => $payload['sources'],
    'suggested_list' => $payload['suggested_list'],
    'students' => $payload['students'],
], JSON_PRETTY_PRINT)."\n";
