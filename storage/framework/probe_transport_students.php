<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\TransportRoute;
use App\Models\TransportStudentRegistration;
use App\Models\AcademicYear;
use App\Models\TransportFeeStructure;
use Illuminate\Support\Facades\Schema;

echo Schema::hasTable('transport_student_registrations') ? "table_ok\n" : "table_missing\n";

$year = AcademicYear::where('schoolID', 18)->orderByDesc('is_current')->orderByDesc('year')->first();
echo 'year=' . ($year ? $year->academic_yearID . '|' . ($year->year_name ?: $year->year) : 'none') . "\n";

$student = Student::with(['subclass.class', 'oldSubclass.class', 'parent', 'school'])
    ->where('schoolID', 18)
    ->where('status', 'Active')
    ->first();
if (!$student) {
    echo "no_student\n";
    exit(1);
}
echo 'student=' . $student->studentID . '|' . $student->admission_number . '|' . trim($student->first_name . ' ' . $student->last_name) . "\n";
echo 'parent=' . ($student->parent->phone ?? $student->emergency_contact_phone ?? '—') . "\n";

$route = TransportRoute::where('schoolID', 18)->where('status', 'Active')->with('pickupPoints')->first();
if (!$route) {
    echo "no_route\n";
    exit(1);
}
echo 'route=' . $route->id . '|' . $route->name . '|pickups=' . $route->pickupPoints->count() . "\n";

$fee = (float) TransportFeeStructure::where('schoolID', 18)
    ->where('academic_yearID', $year->academic_yearID)
    ->where('transport_route_id', $route->id)
    ->where('status', 'Active')
    ->sum('amount');
echo 'fee=' . $fee . "\n";

$pickupId = optional($route->pickupPoints->first())->id;

$reg = TransportStudentRegistration::updateOrCreate(
    [
        'schoolID' => 18,
        'studentID' => $student->studentID,
        'academic_yearID' => $year->academic_yearID,
    ],
    [
        'transport_route_id' => $route->id,
        'transport_pickup_point_id' => $pickupId,
        'transport_fee_amount' => $fee,
        'payment_status' => 'Unpaid',
        'pass_status' => 'Not Issued',
        'status' => 'Active',
        'registered_at' => now(),
        'withdrawn_at' => null,
        'notes' => 'probe',
    ]
);

echo 'registration=' . $reg->id . '|status=' . $reg->status . '|pass=' . $reg->pass_status . "\n";
echo "ok\n";
