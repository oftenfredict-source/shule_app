<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Payment;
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
$studentID = 8606;
$enrollmentID = 6045;
$academicYearID = 26;

$seedRows = [
    [
        'feeID' => 184, // School Fees (800,000)
        'amount_required' => 800000,
        'amount_paid' => 500000,
        'balance' => 300000,
        'payment_status' => 'Incomplete Payment',
        'control_number' => '991808606001',
    ],
    [
        'feeID' => 185, // Examination Fee (50,000)
        'amount_required' => 50000,
        'amount_paid' => 50000,
        'balance' => 0,
        'payment_status' => 'Paid',
        'control_number' => '991808606002',
    ],
    [
        'feeID' => 186, // Admission Fee (30,000)
        'amount_required' => 30000,
        'amount_paid' => 10000,
        'balance' => 20000,
        'payment_status' => 'Incomplete Payment',
        'control_number' => '991808606003',
    ],
];

foreach ($seedRows as $row) {
    Payment::updateOrCreate(
        [
            'schoolID' => $schoolID,
            'studentID' => $studentID,
            'feeID' => $row['feeID'],
            'academic_yearID' => $academicYearID,
        ],
        [
            'enrollmentID' => $enrollmentID,
            'amount_required' => $row['amount_required'],
            'amount_paid' => $row['amount_paid'],
            'balance' => $row['balance'],
            'parent_amount_required' => $row['amount_required'],
            'parent_amount_paid' => $row['amount_paid'],
            'parent_balance' => $row['balance'],
            'payment_status' => $row['payment_status'],
            'control_number' => $row['control_number'],
            'payment_date' => now(),
        ]
    );
}

RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => '255720030817',
    'password' => 'parent123',
    'device_name' => 'probe-fees-summary',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);

$summary = callApi($kernel, 'GET', '/api/v1/parent/fees-summary', $token);
echo "FEES_SUMMARY status={$summary['status']}\n";
echo json_encode($summary['body']['data']['summary'][0] ?? $summary['body'], JSON_PRETTY_PRINT) . "\n";
