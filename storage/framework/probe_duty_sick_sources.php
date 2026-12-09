<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
$date = Carbon::today()->toDateString();

$att = DB::table('attendances')
    ->where('schoolID', $schoolID)
    ->whereDate('attendance_date', $date)
    ->where('status', 'Sick')
    ->count();

$perms = DB::table('student_permissions')
    ->where('schoolID', $schoolID)
    ->where('status', 'approved')
    ->whereIn(DB::raw('LOWER(reason_type)'), ['sick', 'medical'])
    ->where(function ($q) use ($date) {
        $q->where(function ($qq) use ($date) {
            $qq->whereDate('start_date', '<=', $date)->whereDate('end_date', '>=', $date);
        })->orWhere(function ($qq) use ($date) {
            $qq->whereDate('start_date_hours', $date);
        });
    })
    ->count();

$req = DB::table('permission_requests')
    ->where('schoolID', $schoolID)
    ->whereNotNull('studentID')
    ->whereIn('status', ['approved', 'Approved'])
    ->whereIn(DB::raw('LOWER(reason_type)'), ['sick', 'medical'])
    ->whereDate('start_date', '<=', $date)
    ->whereDate('end_date', '>=', $date)
    ->count();

echo "date={$date} attendance_sick={$att} student_perms={$perms} permission_requests={$req}\n";

$sampleStudents = DB::table('student_enrollments as e')
    ->join('students as s', 's.studentID', '=', 'e.studentID')
    ->where('e.status', 'Active')
    ->where('s.schoolID', $schoolID)
    ->select('s.studentID', 's.first_name', 's.last_name', 'e.subclassID')
    ->limit(3)
    ->get();
echo json_encode($sampleStudents)."\n";
