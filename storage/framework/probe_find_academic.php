<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

echo "roles matching academic:\n";
$roles = DB::table('roles')->where('name', 'like', '%Academic%')->orWhere('name', 'like', '%academic%')->get();
foreach ($roles as $r) {
    echo json_encode($r) . "\n";
}

$roleIds = $roles->pluck('id')->all();
if (empty($roleIds)) {
    echo "No academic roles. Listing all roles:\n";
    foreach (DB::table('roles')->orderBy('id')->get() as $r) {
        echo "{$r->id}\t{$r->name}\tschool=" . ($r->schoolID ?? $r->school_id ?? '') . "\n";
    }
    exit(0);
}

echo "\nteachers with Academic roles:\n";
$rows = DB::table('role_user as ru')
    ->join('teachers as t', 't.id', '=', 'ru.teacher_id')
    ->join('roles as r', 'r.id', '=', 'ru.role_id')
    ->whereIn('ru.role_id', $roleIds)
    ->select('t.id', 't.employee_number', 't.first_name', 't.last_name', 't.schoolID', 't.status', 't.position', 'r.name as role_name', 'r.id as role_id')
    ->orderBy('t.schoolID')
    ->orderBy('t.id')
    ->get();

foreach ($rows as $t) {
    $user = User::where('name', $t->employee_number)->first();
    $pass = null;
    if ($user) {
        $guesses = [
            ($t->last_name ?? '') . 'staff',
            strtoupper(($t->last_name ?? '') . 'staff'),
            strtolower(($t->last_name ?? '') . 'staff'),
            ($t->first_name ?? '') . 'staff',
            'Academic@123',
            'academic123',
            'Password1',
            '12345678',
        ];
        foreach ($guesses as $g) {
            if ($g !== 'staff' && Hash::check($g, $user->password)) {
                $pass = $g;
                break;
            }
        }
    }
    echo sprintf(
        "school=%s teacher=%s emp=%s name=%s %s status=%s role=%s user=%s pass=%s\n",
        $t->schoolID,
        $t->id,
        $t->employee_number,
        $t->first_name,
        $t->last_name,
        $t->status,
        $t->role_name,
        $user->id ?? 'none',
        $pass ?? 'unknown'
    );
}

// Also staff users that might be "academic"
echo "\nstaff users (school-linked via other_staff):\n";
$staffUsers = User::where('user_type', 'Staff')->orderBy('id')->limit(40)->get(['id', 'name', 'email']);
foreach ($staffUsers as $u) {
    $os = DB::table('other_staff')->where('employee_number', $u->name)->first();
    $label = $os ? trim(($os->first_name ?? '') . ' ' . ($os->last_name ?? '')) . ' school=' . ($os->schoolID ?? '') : 'no_staff_row';
    $pass = null;
    if ($os) {
        $guesses = [
            ($os->last_name ?? '') . 'staff',
            ($os->first_name ?? '') . 'staff',
            'staff123',
            'Academic@123',
        ];
        foreach ($guesses as $g) {
            if ($g !== 'staff' && Hash::check($g, $u->password)) {
                $pass = $g;
                break;
            }
        }
    }
    echo "user={$u->id} name={$u->name} {$label} pass=" . ($pass ?? 'unknown') . "\n";
}
