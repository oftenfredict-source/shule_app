<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;

$t = Teacher::find(10001);
if (!$t) {
    fwrite(STDERR, "Teacher 10001 not found\n");
    exit(1);
}

$before = $t->phone_number;
$t->phone_number = '0710490428';
$t->save();

echo json_encode([
    'id' => $t->id,
    'name' => trim($t->first_name . ' ' . $t->last_name),
    'employee_number' => $t->employee_number,
    'phone_before' => $before,
    'phone_after' => $t->fresh()->phone_number,
], JSON_PRETTY_PRINT) . "\n";
