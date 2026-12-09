<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportTrip;

$trips = TransportTrip::where('status', 'boarding')->get();
foreach ($trips as $t) {
    $t->status = 'scheduled';
    $t->boarding_opened_at = null;
    $t->save();
    echo "reset id={$t->id} start_at={$t->start_at}\n";
}
echo 'done count=' . $trips->count() . "\n";
