<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$base = 'http://192.168.100.105:5000';
function req($m, $u, $t = null) {
    $ch = curl_init($u);
    $h = ['Accept: application/json'];
    if ($t) $h[] = 'Authorization: Bearer ' . $t;
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => 1, CURLOPT_CUSTOMREQUEST => $m, CURLOPT_HTTPHEADER => $h, CURLOPT_TIMEOUT => 60]);
    $raw = curl_exec($ch);
    $s = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $s, 'json' => json_decode((string) $raw, true)];
}
$login = req('POST', $base . '/api/v1/auth/login');
// need body
$ch = curl_init($base . '/api/v1/auth/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => 1,
    CURLOPT_POST => 1,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode(['username' => '255659163905', 'password' => 'parent123', 'device_name' => 'p']),
]);
$raw = curl_exec($ch);
curl_close($ch);
$token = json_decode($raw, true)['data']['token'] ?? null;

$d = req('GET', $base . '/api/v1/parent/dashboard', $token);
$data = $d['json']['data'] ?? [];
echo 'result_cards=' . json_encode($data['result_cards'] ?? null) . "\n";
echo 'alerts_count=' . count($data['alerts'] ?? []) . "\n";
echo 'services_count=' . count($data['services'] ?? []) . "\n";
$s = req('GET', $base . '/api/v1/parent/services', $token);
echo 'services_http=' . $s['status'] . ' sections=' . count($s['json']['data']['sections'] ?? []) . "\n";
$p = req('GET', $base . '/api/v1/parent/payments', $token);
echo 'filter_ui=' . json_encode($p['json']['data']['filter_ui']['presentation'] ?? null) . ' icon=' . ($p['json']['data']['filter_ui']['icon'] ?? '') . "\n";
echo 'filter_fields=' . count($p['json']['data']['filter_ui']['fields'] ?? []) . "\n";
