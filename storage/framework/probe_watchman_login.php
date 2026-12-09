<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Watchman;
use Illuminate\Support\Facades\Hash;

$pairs = [
    ['255744152323', 'Jitihadi'],
    ['255679153340', 'HASSANI'],
    ['255622731325', 'Hamid'],
];

foreach ($pairs as [$user, $pass]) {
    $u = User::where('name', $user)->first();
    $w = Watchman::where('phone_number', $user)->first();
    echo "user={$user}\n";
    echo '  db_user=' . ($u ? "id={$u->id} type={$u->user_type} name={$u->name}" : 'MISSING') . "\n";
    echo '  watchman=' . ($w ? "id={$w->id} school={$w->schoolID} status={$w->status} first={$w->first_name}" : 'MISSING') . "\n";
    if ($u) {
        echo '  hash_check=' . (Hash::check($pass, $u->password) ? 'YES' : 'NO') . "\n";
        echo '  hash_check_trim=' . (Hash::check(trim($pass), $u->password) ? 'YES' : 'NO') . "\n";
        echo '  hash_check_lower=' . (Hash::check(strtolower($pass), $u->password) ? 'YES' : 'NO') . "\n";
    }
    echo "\n";
}
