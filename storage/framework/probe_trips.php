<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportTrip;
use Illuminate\Support\Facades\Schema;

echo "has_table=" . (Schema::hasTable('transport_trips') ? 'yes' : 'no') . PHP_EOL;
echo "count=" . TransportTrip::count() . PHP_EOL;

$trips = TransportTrip::orderByDesc('id')->limit(10)->get();
foreach ($trips as $t) {
    echo "id={$t->id} school={$t->schoolID} date={$t->trip_date} start={$t->start_at} status={$t->status} route={$t->transport_route_id} vehicle={$t->transport_vehicle_id}" . PHP_EOL;
}

if ($trips->isEmpty()) {
    echo "none" . PHP_EOL;
}
