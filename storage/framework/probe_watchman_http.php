<?php

$base = getenv('PROBE_BASE') ?: 'http://192.168.100.105:5000';
$cookie = tempnam(sys_get_temp_dir(), 'wm');

// GET login page for session + csrf
$ch = curl_init($base . '/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 30,
]);
$html = curl_exec($ch);
curl_close($ch);

$token = null;
if (preg_match('/name="_token"\s+value="([^"]+)"/', (string) $html, $m)) {
    $token = $m[1];
} elseif (preg_match('/name="csrf-token"\s+content="([^"]+)"/', (string) $html, $m)) {
    $token = $m[1];
}

echo 'csrf=' . ($token ? 'yes' : 'no') . "\n";

$ch = curl_init($base . '/auth');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        '_token' => $token,
        'username' => '255622731325',
        'password' => 'Watchman@123',
    ]),
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_TIMEOUT => 30,
]);
$raw = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP={$status}\n";
if (preg_match('/^Location:\s*(.+)$/mi', (string) $raw, $m)) {
    echo 'Location=' . trim($m[1]) . "\n";
}
if (stripos((string) $raw, 'Incorrect') !== false) {
    echo "FAIL_INCORRECT\n";
}

@unlink($cookie);
