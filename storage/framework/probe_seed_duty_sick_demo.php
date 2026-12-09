<?php

/**
 * Demo data for Duty Book → Automatic Sick Students List
 * School 18 / Teacher Asha Mwangi (10001) — today
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\DutySickStudentsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;
$teacherID = 10001;
$date = Carbon::today()->toDateString();
$now = now();

$students = DB::table('student_enrollments as e')
    ->join('students as s', 's.studentID', '=', 'e.studentID')
    ->where('e.status', 'Active')
    ->where('s.schoolID', $schoolID)
    ->select(
        's.studentID',
        's.first_name',
        's.last_name',
        's.parentID',
        'e.subclassID',
        'e.enrollmentID'
    )
    ->orderBy('s.studentID')
    ->limit(5)
    ->get();

if ($students->isEmpty()) {
    fwrite(STDERR, "No Active enrolled students in school {$schoolID}\n");
    exit(1);
}

echo "Seeding Duty Book sick demo for {$date} (school {$schoolID})\n";

// Ensure Asha is on duty this week
$weekStart = Carbon::today()->startOfWeek(Carbon::MONDAY)->toDateString();
$weekEnd = Carbon::today()->endOfWeek(Carbon::SUNDAY)->toDateString();
$termID = DB::table('terms')->where('schoolID', $schoolID)->where('status', 'Active')->value('termID');
$yearID = DB::table('academic_years')->where('schoolID', $schoolID)->where('status', 'Active')->value('academic_yearID');

$onDuty = DB::table('teacher_duties')
    ->where('schoolID', $schoolID)
    ->where('teacherID', $teacherID)
    ->whereDate('start_date', '<=', $date)
    ->whereDate('end_date', '>=', $date)
    ->exists();

if (!$onDuty) {
    DB::table('teacher_duties')->insert([
        'schoolID' => $schoolID,
        'teacherID' => $teacherID,
        'termID' => $termID,
        'academic_yearID' => $yearID,
        'start_date' => $weekStart,
        'end_date' => $weekEnd,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    echo "Assigned Asha on duty {$weekStart} → {$weekEnd}\n";
} else {
    echo "Asha already on duty this week\n";
}

$demos = [
    [
        'student' => $students[0] ?? null,
        'type' => 'attendance',
        'time' => $date.' 08:40:00',
        'remark' => 'Fever and headache (sickbay morning visit)',
    ],
    [
        'student' => $students[1] ?? null,
        'type' => 'medical_permission',
        'reason' => 'medical',
        'desc' => 'Malaria treatment — approved clinic leave',
        'time_mode' => 'days',
    ],
    [
        'student' => $students[2] ?? null,
        'type' => 'medical_permission_hours',
        'reason' => 'sick',
        'desc' => 'Dental appointment (hours)',
        'start_time' => '10:00:00',
        'end_time' => '12:30:00',
    ],
];

foreach ($demos as $demo) {
    $stu = $demo['student'];
    if (!$stu) {
        continue;
    }

    if ($demo['type'] === 'attendance') {
        $q = DB::table('attendances')
            ->where('schoolID', $schoolID)
            ->where('studentID', $stu->studentID)
            ->whereDate('attendance_date', $date);

        $payload = [
            'schoolID' => $schoolID,
            'subclassID' => $stu->subclassID,
            'studentID' => $stu->studentID,
            'teacherID' => $teacherID,
            'attendance_date' => $date,
            'checkin_time' => $demo['time'],
            'checkout_time' => null,
            'status' => 'Sick',
            'remark' => $demo['remark'],
            'updated_at' => $now,
        ];
        if (Schema::hasColumn('attendances', 'enrollmentID')) {
            $payload['enrollmentID'] = $stu->enrollmentID;
        }

        if ($q->exists()) {
            $q->update($payload);
            echo "Updated Sick attendance: {$stu->first_name} {$stu->last_name}\n";
        } else {
            $payload['created_at'] = $now;
            DB::table('attendances')->insert($payload);
            echo "Created Sick attendance: {$stu->first_name} {$stu->last_name}\n";
        }
        continue;
    }

    // Medical / sick permissions
    $isHours = ($demo['type'] === 'medical_permission_hours');
    $exists = DB::table('student_permissions')
        ->where('schoolID', $schoolID)
        ->where('student_id', $stu->studentID)
        ->whereRaw('LOWER(reason_type) = ?', [strtolower($demo['reason'])])
        ->where(function ($q) use ($date, $isHours) {
            if ($isHours) {
                $q->whereDate('start_date_hours', $date);
            } else {
                $q->whereDate('start_date', '<=', $date)->whereDate('end_date', '>=', $date);
            }
        })
        ->exists();

    if ($exists) {
        echo "Permission already exists: {$stu->first_name} {$stu->last_name} ({$demo['reason']})\n";
        continue;
    }

    $perm = [
        'schoolID' => $schoolID,
        'student_id' => $stu->studentID,
        'requester_id' => $stu->parentID ?: 1,
        'requester_type' => 'parent',
        'time_mode' => $isHours ? 'hours' : 'days',
        'days_count' => $isHours ? null : 1,
        'start_date' => $isHours ? null : $date,
        'end_date' => $isHours ? null : $date,
        'start_date_hours' => $isHours ? $date : null,
        'start_time' => $isHours ? ($demo['start_time'] ?? null) : null,
        'end_time' => $isHours ? ($demo['end_time'] ?? null) : null,
        'reason_type' => $demo['reason'],
        'reason_description' => $demo['desc'],
        'attachment' => null,
        'status' => 'approved',
        'hod_status' => 'approved',
        'principal_status' => 'approved',
        'final_status' => 'approved',
        'current_approval_order' => 0,
        'is_chain_completed' => 1,
        'created_at' => $now,
        'updated_at' => $now,
    ];
    if (Schema::hasColumn('student_permissions', 'enrollmentID')) {
        $perm['enrollmentID'] = $stu->enrollmentID;
    }
    if (Schema::hasColumn('student_permissions', 'is_read_by_parent')) {
        $perm['is_read_by_parent'] = 1;
    }

    DB::table('student_permissions')->insert($perm);
    echo "Created {$demo['reason']} permission: {$stu->first_name} {$stu->last_name}\n";
}

$payload = app(DutySickStudentsService::class)->forSchoolDate($schoolID, $date);
echo "\n--- Duty Book will show ---\n";
echo "count={$payload['count']}\n";
echo $payload['suggested_list']."\n";
echo "\nOpen as Asha: Duty Book → today → Fill form → Sick students section.\n";
