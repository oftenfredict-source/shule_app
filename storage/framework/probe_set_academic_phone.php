<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;

$raw = '0616775800';
$digits = preg_replace('/\D+/', '', $raw);
$pure = substr($digits, -9);
$phone255 = '255' . $pure;
$phone0 = '0' . $pure;

$teacher = Teacher::where('employee_number', 'T1234')->where('schoolID', 3)->first()
    ?: Teacher::find(6826);

if (!$teacher) {
    fwrite(STDERR, "Academic teacher not found\n");
    exit(1);
}

$before = $teacher->phone_number;
$teacher->phone_number = $phone255;
$teacher->save();

$user = User::where('name', $teacher->employee_number)->first();

echo "UPDATED\n";
echo "teacherID={$teacher->id}\n";
echo "employee_number={$teacher->employee_number}\n";
echo "name={$teacher->first_name} {$teacher->last_name}\n";
echo "phone_before={$before}\n";
echo "phone_now={$teacher->phone_number}\n";
echo "also_forms={$phone0} / {$phone255}\n";
echo 'user_id=' . ($user->id ?? 'none') . "\n";

// Confirm Academic role still attached
$role = DB::table('role_user as ru')
    ->join('roles as r', 'r.id', '=', 'ru.role_id')
    ->where('ru.teacher_id', $teacher->id)
    ->where('r.name', 'like', '%Academic%')
    ->value('r.name');
echo "academic_role=" . ($role ?: 'none') . "\n";
