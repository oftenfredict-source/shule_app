<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\FeeService;

FeeService::where(function ($q) {
    $q->where('service_key', 'general')
        ->orWhereRaw('LOWER(service_name) = ?', ['general']);
})->update(['status' => 'Inactive']);

$rows = FeeService::orderBy('serviceID')->get(['serviceID', 'schoolID', 'service_name', 'service_key', 'status']);
echo json_encode($rows, JSON_PRETTY_PRINT) . PHP_EOL;
