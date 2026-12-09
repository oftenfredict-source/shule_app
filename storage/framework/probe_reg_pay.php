<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportStudentRegistration;
use App\Models\TransportBoardingLog;

foreach (TransportStudentRegistration::where('schoolID', 18)->where('status', 'Active')->get() as $r) {
    echo "id={$r->id} status={$r->payment_status} amt={$r->transport_fee_amount} at={$r->registered_at}\n";
}
echo "boards_today=" . TransportBoardingLog::where('schoolID', 18)->where('event_type', 'board')->whereDate('trip_date', '2026-12-02')->count() . "\n";
echo "boards_all=" . TransportBoardingLog::where('schoolID', 18)->where('event_type', 'board')->count() . "\n";
