<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Watchman;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

function callApi($kernel, string $method, string $uri, ?string $token = null, array $json = []): array
{
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'application/json',
        'CONTENT_TYPE' => 'application/json',
    ];
    if ($token) {
        $server['HTTP_AUTHORIZATION'] = 'Bearer '.$token;
    }
    $content = $json ? json_encode($json) : null;
    $request = Illuminate\Http\Request::create($uri, $method, [], [], [], $server, $content);
    $response = $kernel->handle($request);

    return [
        'status' => $response->getStatusCode(),
        'body' => json_decode($response->getContent(), true) ?? $response->getContent(),
    ];
}

$watchmen = Watchman::orderByDesc('schoolID')->limit(5)->get();
echo "Watchmen count=" . $watchmen->count() . "\n";
foreach ($watchmen as $w) {
    echo json_encode($w->toArray()) . "\n";
}

$w = $watchmen->firstWhere('status', 'Active') ?? $watchmen->first();
if (!$w) {
    echo "No watchman found\n";
    exit(0);
}

$user = !empty($w->user_id) ? User::find($w->user_id) : null;
if (!$user && !empty($w->phone_number)) {
    $user = User::where('name', $w->phone_number)->first();
}
if (!$user && !empty($w->phone)) {
    $user = User::where('name', $w->phone)->first();
}
if (!$user) {
    $user = User::whereRaw('LOWER(user_type) = ?', ['watchman'])->first();
}
if (!$user) {
    echo "No user row for watchman\n";
    exit(0);
}

$pass = 'watchman123';
$user->password = Hash::make($pass);
$user->save();

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => $user->name,
    'password' => $pass,
    'device_name' => 'watchman-creds-probe',
]);
echo "SELECTED: {$w->first_name} {$w->last_name} (schoolID={$w->schoolID})\n";
echo "username={$user->name} user_type={$user->user_type} password={$pass}\n";
echo "LOGIN status={$login['status']} success=" . (($login['body']['success'] ?? false) ? 'YES' : 'NO') . "\n";
if (!($login['body']['success'] ?? false)) {
    echo json_encode($login['body'], JSON_PRETTY_PRINT) . "\n";
}
