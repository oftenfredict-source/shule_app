<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$summary = json_decode(file_get_contents(__DIR__ . '/transport_demo_school.json'), true);
$school = School::find($summary['schoolID']);
$user = User::where('name', $summary['admin_username'])->first();

echo 'school_ok=' . ($school ? 'YES' : 'NO') . PHP_EOL;
echo 'admin_user_ok=' . ($user ? 'YES' : 'NO') . PHP_EOL;
echo 'password_ok=' . (Hash::check($summary['admin_password'], $user->password ?? '') ? 'YES' : 'NO') . PHP_EOL;
echo 'year_count=' . DB::table('academic_years')->where('schoolID', $summary['schoolID'])->count() . PHP_EOL;
echo 'students=' . DB::table('students')->where('schoolID', $summary['schoolID'])->count() . PHP_EOL;
echo 'enrollments_active=' . DB::table('student_enrollments')->where('schoolID', $summary['schoolID'])->where('status', 'Active')->count() . PHP_EOL;
echo 'classes=' . DB::table('classes')->where('schoolID', $summary['schoolID'])->count() . PHP_EOL;
