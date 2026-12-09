<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('user_type', 'SuperAdmin')->first();
$candidates = ['Admin@3345', 'admin@3345', 'Admin123', 'password', 'ShuleXpert@3345'];

echo "user name={$user->name} email={$user->email}\n";
foreach ($candidates as $pass) {
    echo $pass.' => '.(Hash::check($pass, $user->password) ? 'MATCH' : 'no')."\n";
}
