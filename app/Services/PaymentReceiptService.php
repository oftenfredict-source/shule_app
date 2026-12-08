<?php

namespace App\Services;

use App\Models\Fee;
use App\Models\Payment;
use App\Models\PaymentRecord;
use App\Models\School;
use App\Models\StudentFeePayment;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Builds the official receipt (Swahili with English in brackets) for a single payment record
 * (cash, bank or system confirmation).
 */
class PaymentReceiptService
{
    /** Receipt number of a record (assigned automatically when the payment is saved). */
    public function numberFor(PaymentRecord $record): string
    {
        return $record->receipt_number ?: PaymentRecord::makeReceiptNumber($record);
    }

    public function urlFor(PaymentRecord $record, bool $download = false): string
    {
        // Relative link, so it works on whatever host/port the app is opened from
        $url = route('payment.receipt', ['recordID' => $record->recordID], false);

        return $download ? $url . '?download=1' : $url;
    }

    public function data(PaymentRecord $record): array
    {
        $payment = $record->payment()->with(['student.subclass.class', 'student.parent', 'academicYear', 'fee'])->first();
        $student = $payment ? $payment->student : null;
        $school = $payment ? School::find($payment->schoolID) : null;

        $yearLabel = '';
        if ($payment && $payment->academicYear) {
            $yearLabel = (string) ($payment->academicYear->year_name ?: $payment->academicYear->year);
        }

        // What was this money paid for? (used when the bill has no fee lines)
        $feeName = null;
        if (!empty($record->feeID)) {
            $feeName = Fee::where('feeID', $record->feeID)->value('fee_name');
        }
        if (!$feeName && $payment && $payment->fee) {
            $feeName = $payment->fee->fee_name;
        }

        // Bill position right after this payment (verified payments up to this one).
        $required = $payment ? (float) $payment->amount_required : 0.0;
        $paidToDate = 0.0;
        if ($payment) {
            $paidToDate = (float) PaymentRecord::where('paymentID', $payment->paymentID)
                ->where('is_verified', true)
                ->where('recordID', '<=', $record->recordID)
                ->sum('paid_amount');
        }
        $balance = max(0.0, $required - $paidToDate);

        // The academic-year tag is stored in the notes for reports; it is shown separately here.
        $notes = trim((string) preg_replace('/\[Academic Year:[^\]]*\]\s*/i', '', (string) $record->notes));

        $className = '';
        if ($student && $student->subclass) {
            $className = $this->classLabel($student->subclass->class->class_name ?? '', $student->subclass->subclass_name ?? '');
        }

        $studentName = $student
            ? trim(($student->first_name ?? '') . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . ($student->last_name ?? ''))
            : '-';

        $amount = (float) $record->paid_amount;
        $lines = $this->breakdown($record, $payment, $feeName);

        return [
            'record' => $record,
            'receiptNumber' => $this->numberFor($record),
            'school' => $school,
            'schoolTitle' => $this->schoolTitle($school),
            'schoolName' => mb_strtoupper((string) ($school->school_name ?? 'SCHOOL')),
            'schoolAddressLine' => $this->addressLine($school),
            'schoolPhones' => $school ? $school->formattedPhones() : '',
            'schoolLogo' => $this->imageData($school->school_logo ?? null),
            'schoolStamp' => $this->imageData($school->school_stamp ?? null),
            'schoolSignature' => $this->imageData($school->school_signature ?? null),
            'studentName' => $studentName !== '' ? $studentName : '-',
            'admissionNumber' => $student->admission_number ?? '-',
            'className' => $className !== '' ? $className : '-',
            'yearLabel' => $yearLabel !== '' ? $yearLabel : '-',
            'controlNumber' => $payment->control_number ?? '-',
            'lines' => $lines,
            'amount' => $amount,
            'amountWords' => $this->amountInWords($amount),
            'methodLabel' => $this->methodLabel($record),
            'paymentDate' => $record->payment_date,
            'issuedAt' => now(),
            'receivedBy' => $record->received_by,
            'notes' => $notes,
            'required' => $required,
            'paidToDate' => $paidToDate,
            'balance' => $balance,
            'verified' => (bool) $record->is_verified,
        ];
    }

    public function pdf(PaymentRecord $record)
    {
        $pdf = Pdf::loadView('Admin.pdf.payment_receipt', $this->data($record));
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'chroot' => base_path(),
        ]);
        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }

    public function filename(PaymentRecord $record): string
    {
        return 'Receipt_' . $this->numberFor($record) . '.pdf';
    }

    // ------------------------------------------------------------------
    // Breakdown of this payment across the bill's fee lines
    // ------------------------------------------------------------------

    /**
     * Splits the amount of this record across the fee lines exactly like the system allocates payments:
     * a payment aimed at one fee goes to that fee; a general payment fills fees by priority
     * (must-start fees first, then display order). Earlier verified payments are replayed first so the
     * split shows what THIS payment covered.
     *
     * @return array<int, array{name:string, amount:float}>
     */
    private function breakdown(PaymentRecord $record, ?Payment $payment, ?string $feeName): array
    {
        $amount = (float) $record->paid_amount;
        $fallback = [[
            'name' => $this->bilingualFee($feeName ?: 'School Fees'),
            'amount' => $amount,
        ]];

        if (!$payment) {
            return $fallback;
        }

        $fees = StudentFeePayment::where('student_fee_payments.paymentID', $payment->paymentID)
            ->leftJoin('fees', 'student_fee_payments.feeID', '=', 'fees.feeID')
            ->select(
                'student_fee_payments.feeID',
                'student_fee_payments.fee_name',
                'student_fee_payments.fee_total_amount',
                'fees.fee_name as master_fee_name'
            )
            ->orderBy('fees.must_start_pay', 'desc')
            ->orderBy('fees.display_order', 'asc')
            ->get();

        if ($fees->isEmpty()) {
            return $fallback;
        }

        $paid = [];
        $allocate = function (float $money, $targetFeeID) use ($fees, &$paid): array {
            $alloc = [];
            if (!empty($targetFeeID) && $fees->contains('feeID', $targetFeeID)) {
                $alloc[$targetFeeID] = $money;
                $paid[$targetFeeID] = ($paid[$targetFeeID] ?? 0) + $money;

                return [$alloc, 0.0];
            }
            $rest = $money;
            foreach ($fees as $fee) {
                if ($rest <= 0.004) {
                    break;
                }
                $already = $paid[$fee->feeID] ?? 0;
                $room = (float) $fee->fee_total_amount - $already;
                if ($room <= 0) {
                    continue;
                }
                $take = min($rest, $room);
                $alloc[$fee->feeID] = ($alloc[$fee->feeID] ?? 0) + $take;
                $paid[$fee->feeID] = $already + $take;
                $rest -= $take;
            }

            return [$alloc, max(0.0, $rest)];
        };

        $earlier = PaymentRecord::where('paymentID', $payment->paymentID)
            ->where('is_verified', true)
            ->where('recordID', '<', $record->recordID)
            ->orderBy('recordID')
            ->get();
        foreach ($earlier as $prev) {
            $allocate((float) $prev->paid_amount, $prev->feeID);
        }

        [$alloc, $extra] = $allocate($amount, $record->feeID);

        $lines = [];
        foreach ($fees as $fee) {
            $part = $alloc[$fee->feeID] ?? 0;
            if ($part > 0.004) {
                $lines[] = [
                    'name' => $this->bilingualFee((string) ($fee->fee_name ?: $fee->master_fee_name ?: 'Fee')),
                    'amount' => round($part, 2),
                ];
            }
        }
        if ($extra > 0.004) {
            $lines[] = ['name' => 'Kiasi kilichozidi (Exceed Balance)', 'amount' => round($extra, 2)];
        }

        return $lines ?: $fallback;
    }

    /** "Ada ya Masomo (Tuition Fee)" for well-known fee names; other names are shown as typed. */
    private function bilingualFee(string $name): string
    {
        $name = trim($name);
        $map = [
            '/tuition/i' => 'Ada ya Masomo',
            '/school\s*fee/i' => 'Ada ya Shule',
            '/food|meal|lunch|breakfast/i' => 'Gharama za Chakula',
            '/accom+odation|hostel|boarding|dormitor/i' => 'Malazi (Bweni)',
            '/transport|bus/i' => 'Usafiri',
            '/sport/i' => 'Michezo',
            '/caution|deposit/i' => 'Dhamana',
            '/uniform/i' => 'Sare za Shule',
            '/exam/i' => 'Mitihani',
            '/librar/i' => 'Maktaba',
            '/medic|health/i' => 'Matibabu',
            '/develop/i' => 'Maendeleo',
            '/regist/i' => 'Usajili',
            '/laborat|\blab\b/i' => 'Maabara',
            '/insur/i' => 'Bima',
            '/print/i' => 'Uchapishaji',
            '/secur/i' => 'Ulinzi',
        ];
        foreach ($map as $pattern => $swahili) {
            if (preg_match($pattern, $name)) {
                return $swahili . ' (' . $name . ')';
            }
        }

        return $name;
    }

    // ------------------------------------------------------------------
    // Labels
    // ------------------------------------------------------------------

    private function schoolTitle(?School $school): string
    {
        $type = strtolower((string) ($school->school_type ?? ''));
        if (str_contains($type, 'primary')) {
            return 'SHULE YA MSINGI';
        }
        if (str_contains($type, 'secondary')) {
            return 'SHULE YA SEKONDARI';
        }

        return '';
    }

    /** "S.L.P 121 MOSHI, KILIMANJARO" */
    private function addressLine(?School $school): string
    {
        if (!$school) {
            return '';
        }
        $address = trim((string) $school->address);
        $address = preg_replace('/^P\.?\s?O\.?\s?BOX/i', 'S.L.P', $address);
        $region = trim((string) $school->region);
        if ($region !== '' && stripos($address, $region) === false) {
            $address = trim($address . ($address !== '' ? ', ' : '') . $region);
        }

        return $address;
    }

    /** "Kidato cha Pili (Form II - A)" / "Darasa la Tatu (Standard III - B)" */
    private function classLabel(?string $class, ?string $sub): string
    {
        $class = trim((string) $class);
        $sub = trim((string) $sub);
        $raw = trim($class . ' ' . $sub);
        if ($class === '') {
            return $raw;
        }

        $words = ['one' => 1, 'two' => 2, 'three' => 3, 'four' => 4, 'five' => 5, 'six' => 6, 'seven' => 7];
        $swahili = [1 => 'Kwanza', 2 => 'Pili', 3 => 'Tatu', 4 => 'Nne', 5 => 'Tano', 6 => 'Sita', 7 => 'Saba'];
        $roman = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII'];

        if (preg_match('/^(form|standard|class|grade)\s+(one|two|three|four|five|six|seven|\d+)\b/i', $class, $m)) {
            $n = ctype_digit($m[2]) ? (int) $m[2] : $words[strtolower($m[2])];
            if ($n >= 1 && $n <= 7) {
                $kind = strtolower($m[1]);
                if ($kind === 'form') {
                    $sw = 'Kidato cha ' . $swahili[$n];
                    $en = 'Form ' . $roman[$n];
                } else {
                    $sw = 'Darasa la ' . $swahili[$n];
                    $en = ucfirst($kind) . ' ' . $roman[$n];
                }

                return $sw . ' (' . $en . ($sub !== '' ? ' - ' . $sub : '') . ')';
            }
        }

        return $raw;
    }

    /** "Benki (CRDB - Slip No. 8839201)" / "Fedha Taslimu (Cash)" */
    private function methodLabel(PaymentRecord $record): string
    {
        $source = trim((string) $record->payment_source);
        if (strcasecmp($source, 'Cash') === 0) {
            return 'Fedha Taslimu (Cash)';
        }
        if (strcasecmp($source, 'Bank') === 0) {
            $parts = array_values(array_filter([
                trim((string) $record->bank_name),
                $record->reference_number ? 'Slip No. ' . trim((string) $record->reference_number) : '',
            ]));

            return 'Benki (' . ($parts ? implode(' - ', $parts) : 'Bank') . ')';
        }

        return $source !== '' ? $source : '-';
    }

    // ------------------------------------------------------------------
    // Amount in words (Swahili)
    // ------------------------------------------------------------------

    /** "Shilingi za Kitanzania Laki Sita na Elfu Hamsini Tu." */
    public function amountInWords(float $amount): string
    {
        $whole = (int) floor(round($amount, 2));
        $cents = (int) round(($amount - $whole) * 100);

        $text = 'Shilingi za Kitanzania ' . $this->titleCase($this->swahiliWords($whole));
        if ($cents > 0) {
            $text .= ' na Senti ' . $this->titleCase($this->swahiliWords($cents));
        }

        return $text . ' Tu.';
    }

    private function titleCase(string $text): string
    {
        $out = [];
        foreach (explode(' ', $text) as $word) {
            $out[] = $word === 'na' ? $word : mb_convert_case($word, MB_CASE_TITLE);
        }

        return implode(' ', $out);
    }

    /** 650000 => "laki sita na elfu hamsini" */
    private function swahiliWords(int $n): string
    {
        if ($n === 0) {
            return 'sifuri';
        }

        $ones = [1 => 'moja', 2 => 'mbili', 3 => 'tatu', 4 => 'nne', 5 => 'tano', 6 => 'sita', 7 => 'saba', 8 => 'nane', 9 => 'tisa'];
        $tens = [1 => 'kumi', 2 => 'ishirini', 3 => 'thelathini', 4 => 'arobaini', 5 => 'hamsini', 6 => 'sitini', 7 => 'sabini', 8 => 'themanini', 9 => 'tisini'];

        $below100 = function (int $x) use ($ones, $tens): string {
            if ($x < 10) {
                return $ones[$x];
            }
            $text = $tens[intdiv($x, 10)];

            return $x % 10 ? $text . ' na ' . $ones[$x % 10] : $text;
        };
        $below1000 = function (int $x) use ($ones, $below100): string {
            $parts = [];
            if ($x >= 100) {
                $parts[] = 'mia ' . $ones[intdiv($x, 100)];
                $x %= 100;
            }
            if ($x > 0) {
                $parts[] = $below100($x);
            }

            return implode(' na ', $parts);
        };

        $parts = [];
        if ($n >= 1000000000) {
            $parts[] = 'bilioni ' . $this->swahiliWords(intdiv($n, 1000000000));
            $n %= 1000000000;
        }
        if ($n >= 1000000) {
            $parts[] = 'milioni ' . $this->swahiliWords(intdiv($n, 1000000));
            $n %= 1000000;
        }
        if ($n >= 100000) {
            $parts[] = 'laki ' . $ones[intdiv($n, 100000)];
            $n %= 100000;
        }
        if ($n >= 1000) {
            $parts[] = 'elfu ' . $below100(intdiv($n, 1000));
            $n %= 1000;
        }
        if ($n > 0) {
            $parts[] = $below1000($n);
        }

        return implode(' na ', $parts);
    }

    /** Logo / stamp / signature as an inline image so the PDF renders anywhere. */
    private function imageData(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $path = ltrim($path, '/');
        $parent = dirname(base_path());
        $candidates = [
            public_path($path),
            public_path('uploads/' . $path),
            $parent . '/public_html/' . $path,
            $parent . '/public_html/uploads/' . $path,
            base_path($path),
            base_path('public/' . $path),
        ];
        if (!empty($_SERVER['DOCUMENT_ROOT'])) {
            $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
            $candidates[] = $docRoot . '/' . $path;
            $candidates[] = $docRoot . '/uploads/' . $path;
        }

        foreach ($candidates as $full) {
            if (@is_file($full)) {
                $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION)) ?: 'png';

                return 'data:image/' . $ext . ';base64,' . base64_encode((string) file_get_contents($full));
            }
        }

        return null;
    }
}
