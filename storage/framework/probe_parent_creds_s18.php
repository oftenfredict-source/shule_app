<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ParentModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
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

$schoolID = 18;
$parent = ParentModel::where('schoolID', $schoolID)
    ->where('parentID', 3249)
    ->first();

$phone = (string) $parent->phone;
$password = 'parent123';

$user = User::where('name', $phone)->first();
if (!$user) {
    $user = new User();
    $user->name = $phone;
}
$user->password = Hash::make($password);
$user->user_type = 'parent';
$user->schoolID = $schoolID;
$user->save();

echo "parent: {$parent->first_name} {$parent->last_name} parentID={$parent->parentID}\n";
echo "username={$phone}\n";
echo "password={$password}\n";
echo "user_id={$user->id} user_type={$user->user_type} schoolID={$user->schoolID}\n";

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => $phone,
    'password' => $password,
    'device_name' => 'parent-creds-probe',
]);
echo "LOGIN status={$login['status']} success=" . (($login['body']['success'] ?? false) ? 'YES' : 'NO') . "\n";
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

if ($token) {
    $kids = DB::table('students')->where('parentID', $parent->parentID)->get(['studentID', 'first_name', 'last_name']);
    echo "children=" . json_encode($kids) . "\n";
    $dash = callApi($kernel, 'GET', '/api/v1/parent/dashboard', $token);
    echo "PARENT_DASHBOARD status={$dash['status']}\n";
} else {
    echo json_encode($login['body'], JSON_PRETTY_PRINT) . "\n";
}
