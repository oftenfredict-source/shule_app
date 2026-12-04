<?php

namespace App\Http\Controllers;

use App\Models\PaymentRecord;
use App\Services\PaymentReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PaymentReceiptController extends Controller
{
    /**
     * Receipt of one payment record, as PDF (opens in the browser; ?download=1 saves it).
     */
    public function show(Request $request, int $recordID, PaymentReceiptService $receipts)
    {
        $schoolID = Session::get('schoolID');
        $userType = strtolower((string) Session::get('user_type'));

        if (!$schoolID || !in_array($userType, ['admin', 'teacher', 'staff', 'parent'], true)) {
            abort(403, 'Access denied');
        }

        $record = PaymentRecord::with('payment.student')->where('recordID', $recordID)->first();
        $payment = $record ? $record->payment : null;

        // A user may only see receipts of their own school
        if (!$record || !$payment || (int) $payment->schoolID !== (int) $schoolID) {
            abort(404, 'Receipt not found');
        }

        // Parents only see receipts of their own children
        if ($userType === 'parent') {
            $student = $payment->student;
            if (!$student || (int) $student->parentID !== (int) Session::get('parentID')) {
                abort(403, 'Access denied');
            }
        }

        try {
            $pdf = $receipts->pdf($record);
            $filename = $receipts->filename($record);

            return $request->boolean('download')
                ? $pdf->download($filename)
                : $pdf->stream($filename);
        } catch (\Throwable $e) {
            Log::error('Receipt PDF failed for record ' . $recordID . ': ' . $e->getMessage());
            abort(500, 'Could not generate the receipt: ' . $e->getMessage());
        }
    }
}
