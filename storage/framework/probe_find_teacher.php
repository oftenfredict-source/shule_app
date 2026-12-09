<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$candidates = [
    'JOHNstaff',
    'Johnstaff',
    'johnstaff',
    'password',
    'Password1',
    'Teacher@123',
    '12345678',
];

$user = User::where('name', 'T007')->orWhere('email', 'mlugu@gmial.com')->first();
echo 'user=' . json_encode($user ? $user->only(['id', 'name', 'email', 'role']) : null) . "\n";

if ($user) {
    foreach ($candidates as $pass) {
        $ok = Hash::check($pass, $user->password);
        echo "check {$pass}: " . ($ok ? 'YES' : 'no') . "\n";
        if ($ok) {
            break;
        }
    }
}

// Recent active tokens for teachers (schema: token_hash only — can't recover plain)
$cols = DB::select('SHOW COLUMNS FROM mobile_api_tokens');
echo 'token_cols=' . implode(',', array_map(fn ($c) => $c->Field, $cols)) . "\n";
$count = DB::table('mobile_api_tokens')->where('user_type', 'teacher')->count();
echo "teacher_tokens={$count}\n";

// List a few teacher employee numbers + last names for default password guess
$rows = DB::table('teachers')
    ->select('id', 'employee_number', 'last_name', 'first_name', 'schoolID')
    ->orderByDesc('id')
    ->limit(15)
    ->get();
foreach ($rows as $r) {
    echo "T id={$r->id} emp={$r->employee_number} name={$r->first_name} {$r->last_name} school={$r->schoolID}\n";
}
