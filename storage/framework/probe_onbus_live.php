<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportBoardingLog;
use App\Models\TransportTrip;
use App\Models\TransportVehicleLocation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

$today = Carbon::today()->toDateString();
echo "today=$today\n";
echo "logs_total=" . TransportBoardingLog::count() . "\n";
echo "logs_today=" . TransportBoardingLog::where('trip_date', $today)->count() . "\n";
foreach (TransportBoardingLog::orderByDesc('id')->limit(8)->get() as $l) {
    echo "log id={$l->id} school={$l->schoolID} date={$l->trip_date} type={$l->event_type} trip={$l->transport_trip_id} vehicle={$l->transport_vehicle_id} student={$l->studentID}\n";
}
echo "trips:\n";
foreach (TransportTrip::orderByDesc('id')->limit(5)->get() as $t) {
    echo "trip id={$t->id} school={$t->schoolID} date={$t->trip_date} status={$t->status} vehicle={$t->transport_vehicle_id}\n";
}
echo "locations=" . TransportVehicleLocation::count() . "\n";
foreach (TransportVehicleLocation::orderByDesc('id')->limit(5)->get() as $loc) {
    echo "loc id={$loc->id} school={$loc->schoolID} vehicle={$loc->transport_vehicle_id} lat={$loc->latitude} lng={$loc->longitude} at={$loc->recorded_at}\n";
}
