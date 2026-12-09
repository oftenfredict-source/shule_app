<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$rows = DB::table('watchmen')
    ->orderByDesc('id')
    ->limit(30)
    ->get();

if ($rows->isEmpty()) {
    echo "NO_WATCHMEN\n";
    exit(0);
}

foreach ($rows as $w) {
    $user = User::where('name', $w->phone_number)
        ->orWhere(function ($q) use ($w) {
            if (!empty($w->email)) {
                $q->where('email', $w->email);
            }
        })
        ->first();

    $defaultPass = (string) ($w->first_name ?? '');
    $matchesDefault = $user ? Hash::check($defaultPass, $user->password) : false;

    echo sprintf(
        "id=%s school=%s name=%s %s phone=%s email=%s status=%s user_id=%s user_type=%s default_pass_ok=%s\n",
        $w->id,
        $w->schoolID ?? '',
        $w->first_name ?? '',
        $w->last_name ?? '',
        $w->phone_number ?? '',
        $w->email ?? '',
        $w->status ?? '',
        $user->id ?? 'none',
        $user->user_type ?? 'none',
        $matchesDefault ? 'YES' : 'no'
    );
}
