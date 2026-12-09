<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('name', 'TTRN26120113081601')->first();
if (!$user) {
    fwrite(STDERR, "User TTRN26120113081601 not found\n");
    exit(1);
}

$user->password = Hash::make('123456');
$user->save();

echo json_encode([
    'id' => $user->id,
    'username' => $user->name,
    'user_type' => $user->user_type,
    'password_set' => '123456',
    'hash_check' => Hash::check('123456', $user->fresh()->password),
], JSON_PRETTY_PRINT) . "\n";
