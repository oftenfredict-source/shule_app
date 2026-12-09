<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Watchman;
use Illuminate\Support\Facades\Hash;

// Prefer school 3 (same as teacher T007); fall back to any active watchman.
$watchman = Watchman::where('schoolID', 3)->where('status', 'Active')->first()
    ?: Watchman::where('status', 'Active')->orderBy('id')->first();

if (!$watchman) {
    fwrite(STDERR, "No active watchman found\n");
    exit(1);
}

$user = User::where('name', $watchman->phone_number)->where('user_type', 'Watchman')->first();
if (!$user) {
    $user = User::where('name', $watchman->phone_number)->first();
}

if (!$user) {
    fwrite(STDERR, "No user for phone {$watchman->phone_number}\n");
    exit(1);
}

$newPassword = 'Watchman@123';
$user->password = Hash::make($newPassword);
$user->save();

echo "RESET_OK\n";
echo "schoolID={$watchman->schoolID}\n";
echo "watchman={$watchman->first_name} {$watchman->last_name}\n";
echo "username={$watchman->phone_number}\n";
echo "password={$newPassword}\n";

// Verify via same resolver the web login uses
$candidates = User::where('name', $watchman->phone_number)->get();
$matched = $candidates->filter(fn ($u) => Hash::check($newPassword, $u->password));
echo 'hash_ok=' . ($matched->count() === 1 ? 'YES' : 'NO') . "\n";

// HTTP web login (form POST to /login route name auth)
$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';
$ch = curl_init($base . '/auth');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'username' => $watchman->phone_number,
        'password' => $newPassword,
    ]),
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_TIMEOUT => 30,
]);
$raw = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err = curl_error($ch);
curl_close($ch);

echo "HTTP_STATUS={$status}\n";
if ($err) {
    echo "CURL_ERR={$err}\n";
}
if (preg_match('/^Location:\s*(.+)$/mi', (string) $raw, $m)) {
    echo 'Location=' . trim($m[1]) . "\n";
}
if (stripos((string) $raw, 'Incorrect username or password') !== false) {
    echo "BODY_HAS_INCORRECT_PASSWORD\n";
}
if (stripos((string) $raw, 'watchman') !== false) {
    echo "BODY_MENTIONS_WATCHMAN\n";
}
