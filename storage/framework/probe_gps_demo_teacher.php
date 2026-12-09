<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\GpsAttendanceDeviceLock;
use App\Models\School;
use App\Models\SchoolGpsAttendanceSetting;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.114:5000';
$schoolID = 18; // TRANSPORT DEMO SECONDARY SCHOOL
$password = 'Teacher@1234';

$school = School::find($schoolID);
if (!$school) {
    echo "school missing\n";
    exit(1);
}

$settings = SchoolGpsAttendanceSetting::forSchool($schoolID);
if (!$settings->latitude || !$settings->longitude) {
    $settings->latitude = -6.1630;
    $settings->longitude = 35.7516;
}
$settings->radius_meters = max(150, (int) $settings->radius_meters);
$settings->is_enabled = true;
$settings->reject_mock_location = true;
if (empty($settings->location_name)) {
    $settings->location_name = 'Demo campus (GPS attendance test)';
}
$settings->save();

$teacher = Teacher::where('schoolID', $schoolID)->where('status', 'Active')->orderBy('id')->first();
if (!$teacher) {
    echo "no teacher\n";
    exit(1);
}

$username = (string) $teacher->employee_number;
$user = User::where('name', $username)->where('user_type', 'Teacher')->first();
if (!$user) {
    $user = User::where('name', $username)->first();
}
if (!$user) {
    echo "no user for {$username}\n";
    exit(1);
}

$user->password = Hash::make($password);
$user->user_type = 'Teacher';
if (Schema::hasColumn('users', 'must_change_default_password')) {
    $user->must_change_default_password = false;
}
if (Schema::hasColumn('users', 'force_password_change')) {
    $user->force_password_change = false;
}
$user->save();

if (Schema::hasColumn('teachers', 'must_change_default_password')) {
    $teacher->must_change_default_password = false;
    $teacher->save();
}

$lock = GpsAttendanceDeviceLock::forPerson($schoolID, 'teacher', (int) $teacher->id);
$lock->update([
    'is_locked' => false,
    'device_key' => null,
    'device_name' => null,
    'unlocked_at' => now(),
    'unlock_reason' => 'demo reset for testing',
]);

foreach (['127.0.0.1', '192.168.100.114', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}

$ch = curl_init($base . '/api/v1/auth/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'username' => $username,
        'password' => $password,
        'device_name' => 'GPS demo phone',
    ]),
    CURLOPT_TIMEOUT => 30,
]);
$raw = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$json = json_decode((string) $raw, true);

$hubOk = 'SKIP';
$token = $json['token'] ?? $json['data']['token'] ?? null;
if ($token) {
    $ch2 = curl_init($base . '/api/v1/teacher/system-attendance?device_key=demo-device-key-aaaa');
    curl_setopt_array($ch2, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Authorization: Bearer ' . $token,
        ],
        CURLOPT_TIMEOUT => 30,
    ]);
    $hubRaw = curl_exec($ch2);
    $hubStatus = (int) curl_getinfo($ch2, CURLINFO_HTTP_CODE);
    curl_close($ch2);
    $hub = json_decode((string) $hubRaw, true);
    $hubOk = ($hub['success'] ?? false) ? 'YES' : ('NO http=' . $hubStatus);
}

echo "school={$school->school_name} (ID {$schoolID})\n";
echo "teacher={$teacher->first_name} {$teacher->last_name} (ID {$teacher->id})\n";
echo "username={$username}\n";
echo "password={$password}\n";
echo "gps_ready=" . ($settings->fresh()->isReadyForMobile() ? 'YES' : 'NO') . "\n";
echo "campus={$settings->latitude}, {$settings->longitude} r={$settings->radius_meters}m\n";
echo "login_http={$status} login_ok=" . (($json['success'] ?? false) ? 'YES' : 'NO') . "\n";
echo "system_attendance_hub={$hubOk}\n";
if (!($json['success'] ?? false)) {
    echo "login_body=" . substr((string) $raw, 0, 500) . "\n";
}
