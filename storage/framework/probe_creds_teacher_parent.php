<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ParentModel;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';

function login(string $base, string $username, string $password): array
{
    $ch = curl_init($base . '/api/v1/auth/login');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode([
            'username' => $username,
            'password' => $password,
            'device_name' => 'creds-probe',
        ]),
        CURLOPT_TIMEOUT => 30,
    ]);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['status' => $status, 'json' => json_decode((string) $raw, true), 'raw' => (string) $raw];
}

foreach (['127.0.0.1', '192.168.100.105', '::1'] as $ip) {
    RateLimiter::clear('login.' . $ip);
}

// ── Teacher (Academic) ──────────────────────────────────────────────────────
$role = DB::table('roles')->where('schoolID', 3)->where('name', 'Academic')->first();
$teacherId = $role
    ? DB::table('role_user')->where('role_id', $role->id)->value('teacher_id')
    : null;
$teacher = Teacher::find($teacherId);
$tUser = User::where('name', $teacher->employee_number)->first();
$tPass = 'academic123';
$tUser->password = Hash::make($tPass);
$tUser->user_type = 'Teacher';
$tUser->save();
$tLogin = login($base, $teacher->employee_number, $tPass);

echo "=== TEACHER ===\n";
echo "full_name={$teacher->first_name} {$teacher->last_name}\n";
echo "username={$teacher->employee_number}\n";
echo "password={$tPass}\n";
echo "role=Academic schoolID={$teacher->schoolID} teacherID={$teacher->id}\n";
echo "login_ok=" . (($tLogin['json']['success'] ?? false) ? 'YES' : 'NO') . " http={$tLogin['status']}\n";

// ── Parent: must use user_type "parent" and users.name == parents.phone ──────
$parent = ParentModel::where('schoolID', 3)
    ->whereNotNull('phone')
    ->where('phone', '!=', '')
    ->orderBy('parentID')
    ->first();

$phone = (string) $parent->phone;
$digits = preg_replace('/\D+/', '', $phone);
$variants = array_values(array_unique(array_filter([
    $phone,
    $digits,
    strlen($digits) === 10 && str_starts_with($digits, '0') ? ('255' . substr($digits, 1)) : null,
    strlen($digits) === 9 ? ('255' . $digits) : null,
    strlen($digits) === 12 && str_starts_with($digits, '255') ? ('0' . substr($digits, 3)) : null,
])));

// Prefer existing parent user, else create on the phone value stored on the parent row
$pUser = User::whereIn('name', $variants)->where('user_type', 'parent')->first()
    ?: User::whereIn('name', $variants)->first();

if (!$pUser) {
    $pUser = new User();
    $pUser->name = $phone; // ApiController looks up ParentModel::where('phone', $username)
}
$pPass = 'parent123';
$pUser->name = $phone; // keep aligned with parents.phone for lookup after login
$pUser->password = Hash::make($pPass);
$pUser->user_type = 'parent'; // lowercase required by ApiController switch
$pUser->schoolID = $parent->schoolID;
$pUser->save();

$pLogin = login($base, $phone, $pPass);
$loginUser = $phone;
if (!($pLogin['json']['success'] ?? false)) {
    foreach ($variants as $v) {
        $try = login($base, $v, $pPass);
        if ($try['json']['success'] ?? false) {
            $pLogin = $try;
            $loginUser = $v;
            break;
        }
    }
}

$kids = DB::table('students')
    ->where('parentID', $parent->parentID)
    ->limit(5)
    ->get(['studentID', 'first_name', 'last_name', 'admission_number']);

echo "\n=== PARENT ===\n";
echo "full_name={$parent->first_name} {$parent->last_name}\n";
echo "username={$loginUser}\n";
echo "password={$pPass}\n";
echo "parentID={$parent->parentID} schoolID={$parent->schoolID} phone={$phone}\n";
echo "children=" . json_encode($kids) . "\n";
echo "login_ok=" . (($pLogin['json']['success'] ?? false) ? 'YES' : 'NO') . " http={$pLogin['status']}\n";
if (!($pLogin['json']['success'] ?? false)) {
    echo substr($pLogin['raw'], 0, 400) . "\n";
}
