<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

$role = DB::table('roles')->where('schoolID', 3)->where('name', 'Academic')->first();
if (!$role) {
    fwrite(STDERR, "No Academic role for school 3\n");
    exit(1);
}

$teacherId = DB::table('role_user')->where('role_id', $role->id)->value('teacher_id');
$teacher = Teacher::find($teacherId);
if (!$teacher) {
    fwrite(STDERR, "No teacher with Academic role\n");
    exit(1);
}

$user = User::where('name', $teacher->employee_number)->where('user_type', 'Teacher')->first()
    ?: User::where('name', $teacher->employee_number)->first();

if (!$user) {
    fwrite(STDERR, "No login user for {$teacher->employee_number}\n");
    exit(1);
}

$pass = 'academic123';
$user->password = Hash::make($pass);
$user->user_type = 'Teacher';
$user->save();

foreach (['127.0.0.1', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}

echo "RESET_OK\n";
echo "schoolID={$teacher->schoolID}\n";
echo "teacherID={$teacher->id}\n";
echo "role=Academic\n";
echo "username={$teacher->employee_number}\n";
echo "password={$pass}\n";
echo "name={$teacher->first_name} {$teacher->last_name}\n";
echo 'hash_ok=' . (Hash::check($pass, $user->fresh()->password) ? 'YES' : 'NO') . "\n";

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';
$ch = curl_init($base . '/api/v1/auth/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'username' => $teacher->employee_number,
        'password' => $pass,
        'device_name' => 'probe-academic',
    ]),
    CURLOPT_TIMEOUT => 30,
]);
$body = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$json = json_decode((string) $body, true);
echo "LOGIN_HTTP={$status}\n";
echo 'force_password_change=' . var_export($json['data']['force_password_change'] ?? $json['force_password_change'] ?? null, true) . "\n";
echo 'roles=' . json_encode($json['data']['teacher_roles'] ?? $json['teacher_roles'] ?? null) . "\n";
if (!($json['success'] ?? false)) {
    echo substr((string) $body, 0, 500) . "\n";
}
