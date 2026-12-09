<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\TransportStudentRegistration;
use Illuminate\Support\Facades\DB;

foreach ([18] as $schoolID) {
  echo "school=$schoolID\n";
  foreach (AcademicYear::where('schoolID',$schoolID)->orderByDesc('is_current')->get(['academic_yearID','year','year_name','is_current']) as $y) {
    $c = TransportStudentRegistration::where('schoolID',$schoolID)->where('academic_yearID',$y->academic_yearID)->where('status','Active')->count();
    echo " year={$y->academic_yearID} {$y->year_name} current={$y->is_current} regs=$c\n";
  }
  echo " regs_no_year_filter=" . TransportStudentRegistration::where('schoolID',$schoolID)->where('status','Active')->count() . "\n";
  $byYear = TransportStudentRegistration::where('schoolID',$schoolID)->where('status','Active')
    ->select('academic_yearID', DB::raw('count(*) c'), DB::raw('sum(transport_fee_amount) exp'))
    ->groupBy('academic_yearID')->get();
  foreach ($byYear as $r) echo " reg_year={$r->academic_yearID} c={$r->c} exp={$r->exp}\n";
}
