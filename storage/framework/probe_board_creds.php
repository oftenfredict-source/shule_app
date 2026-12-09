<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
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

// Clean up accidental user 9402 if created
User::where('id', 9402)->where('name', '0744341239')->delete();

$user = User::find(9385);
$pass = 'board123';
$user->password = Hash::make($pass);
$user->save();

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => $user->name,
    'password' => $pass,
    'device_name' => 'board-creds-probe',
]);
echo "username={$user->name} user_type={$user->user_type} password={$pass}\n";
echo "LOGIN status={$login['status']} success=" . (($login['body']['success'] ?? false) ? 'YES' : 'NO') . "\n";
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);
if ($token) {
    $dash = callApi($kernel, 'GET', '/api/v1/board/dashboard', $token);
    echo "BOARD_DASHBOARD status={$dash['status']}\n";
} else {
    echo json_encode($login['body'], JSON_PRETTY_PRINT) . "\n";
}
