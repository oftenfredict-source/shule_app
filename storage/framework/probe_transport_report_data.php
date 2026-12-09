<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportStudentRegistration;
use App\Models\StudentFeePayment;
use App\Models\PaymentRecord;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
echo "regs=" . TransportStudentRegistration::where('schoolID', $schoolID)->where('status','Active')->count() . PHP_EOL;
$regs = TransportStudentRegistration::where('schoolID', $schoolID)->where('status','Active')->get(['studentID','feeID','transport_fee_amount','payment_status','registered_at','created_at']);
echo "sample_regs=" . $regs->count() . PHP_EOL;
$feeIds = $regs->pluck('feeID')->filter()->unique()->values();
$studentIds = $regs->pluck('studentID')->unique()->values();
echo "feeIds=" . $feeIds->implode(',') . PHP_EOL;
echo "sfp=" . StudentFeePayment::where('schoolID',$schoolID)->whereIn('studentID',$studentIds)->whereIn('feeID',$feeIds)->sum('amount_paid') . PHP_EOL;
if (DB::getSchemaBuilder()->hasTable('payment_records')) {
  echo "pr_count=" . PaymentRecord::join('payments','payments.paymentID','=','payment_records.paymentID')
    ->where('payments.schoolID',$schoolID)
    ->whereIn('payments.studentID',$studentIds)
    ->whereIn('payment_records.feeID',$feeIds)
    ->count() . PHP_EOL;
  echo "pr_sum=" . PaymentRecord::join('payments','payments.paymentID','=','payment_records.paymentID')
    ->where('payments.schoolID',$schoolID)
    ->whereIn('payments.studentID',$studentIds)
    ->whereIn('payment_records.feeID',$feeIds)
    ->sum('payment_records.paid_amount') . PHP_EOL;
}
echo "expenses=" . Expense::where('schoolID',$schoolID)->where('status','Approved')->where(function($q){
  $q->where('expense_category','like','%Transport%')->orWhere('expense_category','like','%Logistics%');
})->sum('amount') . PHP_EOL;
