<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Result;
use Illuminate\Support\Facades\DB;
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

$studentID = 8606;
$examID = 165;
$schoolID = 18;

// 1. Release exam 165
DB::table('examinations')->where('examID', $examID)->update([
    'status' => 'results_available',
    'approval_status' => 'Approved',
    'updated_at' => now(),
]);

// 2. Seed realistic marks for all 9 subjects in subclass 202
$scores = [
    1573 => ['marks' => 84, 'grade' => 'A', 'remark' => 'Excellent'],   // Mathematics
    1574 => ['marks' => 78, 'grade' => 'A', 'remark' => 'Very Good'],   // Kiswahili
    1575 => ['marks' => 81, 'grade' => 'A', 'remark' => 'Excellent'],   // English
    1576 => ['marks' => 72, 'grade' => 'B', 'remark' => 'Very Good'],   // Biology
    1577 => ['marks' => 68, 'grade' => 'B', 'remark' => 'Good'],        // Civics
    1578 => ['marks' => 76, 'grade' => 'A', 'remark' => 'Very Good'],   // Physics
    1579 => ['marks' => 70, 'grade' => 'B', 'remark' => 'Good'],        // Chemistry
    1580 => ['marks' => 64, 'grade' => 'C', 'remark' => 'Satisfactory'],// Geography
    1581 => ['marks' => 79, 'grade' => 'A', 'remark' => 'Very Good'],   // History
];

foreach ($scores as $classSubjectID => $row) {
    Result::updateOrCreate(
        [
            'studentID' => $studentID,
            'examID' => $examID,
            'class_subjectID' => $classSubjectID,
        ],
        [
            'marks' => $row['marks'],
            'grade' => $row['grade'],
            'remark' => $row['remark'],
            'status' => 'allowed',
            'parent_status' => 'enabled',
        ]
    );
}

echo "Seeded " . count($scores) . " results for studentID={$studentID} examID={$examID}\n";

// 3. Verify via Parent Mobile API
RateLimiter::clear('login.127.0.0.1');
$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => '255720030817',
    'password' => 'parent123',
    'device_name' => 'probe-parent-results',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);
echo "LOGIN status={$login['status']}\n";

$dash = callApi($kernel, 'GET', '/api/v1/parent/dashboard', $token);
$cards = $dash['body']['data']['result_cards'] ?? ($dash['body']['result_cards'] ?? []);
echo "DASHBOARD status={$dash['status']} result_cards_count=" . count($cards) . "\n";
if (!empty($cards)) {
    echo "FIRST_CARD=" . json_encode($cards[0], JSON_PRETTY_PRINT) . "\n";
}

$res = callApi($kernel, 'GET', '/api/v1/parent/results?student=8606&exam=165&type=exam&term=first_term&year=2026&academic_yearID=26', $token);
echo "RESULTS status={$res['status']}\n";
$resultsPayload = $res['body']['data']['results'] ?? ($res['body']['results'] ?? $res['body']);
echo substr(json_encode($resultsPayload, JSON_PRETTY_PRINT), 0, 1200) . "\n";
