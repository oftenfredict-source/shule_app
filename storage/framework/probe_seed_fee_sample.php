<?php

/**
 * Seed sample fee data for TRANSPORT DEMO school (schoolID 18 by default).
 * Run: php storage/framework/probe_seed_fee_sample.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\Bank;
use App\Models\ClassModel;
use App\Models\Fee;
use App\Models\FeeInstallment;
use App\Models\FeeService;
use App\Models\School;
use App\Models\SchoolBankAccount;
use App\Models\Term;
use App\Models\TransportFeeStructure;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
$summaryFile = __DIR__ . '/transport_demo_school.json';
if (is_file($summaryFile)) {
    $summary = json_decode(file_get_contents($summaryFile), true);
    if (!empty($summary['schoolID'])) {
        $schoolID = (int) $summary['schoolID'];
    }
}

$school = School::find($schoolID);
if (!$school) {
    fwrite(STDERR, "School {$schoolID} not found.\n");
    exit(1);
}

$year = AcademicYear::where('schoolID', $schoolID)
    ->orderByDesc('is_current')
    ->orderByDesc('year')
    ->first();
if (!$year) {
    fwrite(STDERR, "No academic year for school {$schoolID}.\n");
    exit(1);
}

$classes = ClassModel::where('schoolID', $schoolID)
    ->where('status', 'Active')
    ->orderBy('class_name')
    ->get();
if ($classes->isEmpty()) {
    fwrite(STDERR, "No active classes for school {$schoolID}.\n");
    exit(1);
}

$bank = Bank::where('status', 'Active')->orderBy('bankID')->first();
if (!$bank) {
    $bank = Bank::create([
        'bank_name' => 'CRDB',
        'bank_code' => 'CRDB',
        'status' => 'Active',
    ]);
}

$created = [
    'bank_account' => false,
    'services' => 0,
    'fees' => 0,
    'installments' => 0,
    'transport_term_links' => 0,
];

DB::transaction(function () use ($school, $schoolID, $year, $classes, $bank, &$created) {
    $account = SchoolBankAccount::firstOrCreate(
        [
            'schoolID' => $schoolID,
            'account_number' => 'TRN' . $schoolID . '0012345678',
        ],
        [
            'bankID' => $bank->bankID,
            'account_name' => $school->school_name,
            'status' => SchoolBankAccount::STATUS_APPROVED,
            'otp_verified_at' => now(),
            'reviewed_at' => now(),
        ]
    );
    if ($account->status !== SchoolBankAccount::STATUS_APPROVED) {
        $account->update([
            'status' => SchoolBankAccount::STATUS_APPROVED,
            'otp_verified_at' => $account->otp_verified_at ?: now(),
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);
    }
    $created['bank_account'] = true;

    $general = FeeService::updateOrCreate(
        ['schoolID' => $schoolID, 'service_key' => 'general'],
        [
            'service_name' => 'General',
            'service_type' => 'general',
            'status' => 'Inactive',
            'sort_order' => 1,
        ]
    );
    $transport = FeeService::updateOrCreate(
        ['schoolID' => $schoolID, 'service_key' => 'transport'],
        [
            'service_name' => 'Transport',
            'service_type' => 'transport',
            'status' => 'Active',
            'sort_order' => 2,
        ]
    );
    $created['services'] = 2;

    $terms = Term::where('schoolID', $schoolID)
        ->where(function ($q) use ($year) {
            $q->where('academic_yearID', $year->academic_yearID)
                ->orWhere(function ($yearQ) use ($year) {
                    $yearQ->whereNull('academic_yearID')->where('year', $year->year);
                });
        })
        ->orderBy('term_number')
        ->orderBy('start_date')
        ->get();

    // Ensure Term 1–4 sample terms exist for installment / transport linking
    if ($terms->count() < 4) {
        $y = (int) $year->year;
        $samples = [
            1 => ['Term 1', "{$y}-01-01", "{$y}-04-30"],
            2 => ['Term 2', "{$y}-05-01", "{$y}-06-30"],
            3 => ['Term 3', "{$y}-07-01", "{$y}-09-30"],
            4 => ['Term 4', "{$y}-10-01", "{$y}-12-31"],
        ];
        foreach ($samples as $num => [$name, $start, $end]) {
            Term::firstOrCreate(
                [
                    'schoolID' => $schoolID,
                    'year' => $y,
                    'term_number' => $num,
                ],
                [
                    'academic_yearID' => $year->academic_yearID,
                    'term_name' => $name,
                    'start_date' => $start,
                    'end_date' => $end,
                    'status' => 'Active',
                    'notes' => 'Sample term for fee demo',
                ]
            );
        }
        $terms = Term::where('schoolID', $schoolID)
            ->where('academic_yearID', $year->academic_yearID)
            ->orderBy('term_number')
            ->get();
    }

    $feeBlueprints = [
        [
            'fee_name' => 'School Fees',
            'amount' => 800000,
            'duration' => 'Year',
            'description' => 'Annual school fees (sample)',
            'must_start_pay' => true,
            'display_order' => 0,
            'serviceID' => null,
            'installments' => true,
            'classes' => 'all',
        ],
        [
            'fee_name' => 'Examination Fee',
            'amount' => 50000,
            'duration' => 'Year',
            'description' => 'Examination fee (sample)',
            'must_start_pay' => false,
            'display_order' => 1,
            'serviceID' => null,
            'installments' => false,
            'classes' => 'all',
        ],
        [
            'fee_name' => 'Admission Fee',
            'amount' => 30000,
            'duration' => 'One-time',
            'description' => 'New student admission fee (sample)',
            'must_start_pay' => true,
            'display_order' => 2,
            'serviceID' => null,
            'installments' => false,
            'classes' => 'first',
        ],
        [
            'fee_name' => 'Transport Fee',
            'amount' => 500000,
            'duration' => 'Year',
            'description' => 'Transport service fee (sample; route amounts are in Transport tab)',
            'must_start_pay' => false,
            'display_order' => 3,
            'serviceID' => $transport->serviceID,
            'installments' => true,
            'classes' => 'all',
        ],
    ];

    foreach ($classes as $class) {
        foreach ($feeBlueprints as $bp) {
            if ($bp['classes'] === 'first' && $class->classID !== $classes->first()->classID) {
                continue;
            }

            $fee = Fee::updateOrCreate(
                [
                    'schoolID' => $schoolID,
                    'classID' => $class->classID,
                    'fee_name' => $bp['fee_name'],
                ],
                [
                    'serviceID' => $bp['serviceID'],
                    'amount' => $bp['amount'],
                    'must_start_pay' => $bp['must_start_pay'],
                    'display_order' => $bp['display_order'],
                    'duration' => $bp['duration'],
                    'description' => $bp['description'],
                    'status' => 'Active',
                    'account_mode' => 'single',
                    'bank_account_id' => $account->accountID,
                    'has_breakdown' => false,
                    'allow_installments' => (bool) $bp['installments'],
                    'default_installment_type' => $bp['installments'] ? 'Term' : null,
                    'number_of_installments' => $bp['installments'] ? max(2, $terms->count()) : null,
                    'allow_partial_payment' => (bool) $bp['installments'],
                ]
            );
            $created['fees']++;

            if (!$bp['installments']) {
                FeeInstallment::where('feeID', $fee->feeID)
                    ->where('academic_yearID', $year->academic_yearID)
                    ->delete();
                continue;
            }

            FeeInstallment::where('feeID', $fee->feeID)
                ->where('academic_yearID', $year->academic_yearID)
                ->delete();

            $termList = $terms->isNotEmpty() ? $terms : collect([
                (object) ['term_name' => 'Term 1'],
                (object) ['term_name' => 'Term 2'],
            ]);
            $count = $termList->count();
            $totalCents = (int) round(((float) $fee->amount) * 100);
            $baseCents = intdiv($totalCents, $count);
            $remaining = $totalCents - ($baseCents * $count);

            $i = 1;
            foreach ($termList as $term) {
                $amountCents = $baseCents + ($i === $count ? $remaining : 0);
                FeeInstallment::create([
                    'feeID' => $fee->feeID,
                    'academic_yearID' => $year->academic_yearID,
                    'installment_name' => $term->term_name,
                    'installment_type' => 'Term',
                    'installment_number' => $i,
                    'amount' => $amountCents / 100,
                    'status' => 'Active',
                ]);
                $created['installments']++;
                $i++;
            }
        }
    }

    // Link existing transport fee structures to registered terms
    foreach ($terms as $term) {
        $updated = TransportFeeStructure::where('schoolID', $schoolID)
            ->where('academic_yearID', $year->academic_yearID)
            ->where('term_number', $term->term_number)
            ->where(function ($q) {
                $q->whereNull('termID')->orWhere('termID', 0);
            })
            ->update([
                'termID' => $term->termID,
                'term_label' => $term->term_name,
            ]);
        $created['transport_term_links'] += $updated;
    }
});

$out = [
    'schoolID' => $schoolID,
    'school_name' => $school->school_name,
    'academic_yearID' => $year->academic_yearID,
    'created' => $created,
    'bank_accounts' => SchoolBankAccount::where('schoolID', $schoolID)->get(['accountID', 'account_number', 'account_name', 'status']),
    'services' => FeeService::where('schoolID', $schoolID)->get(['serviceID', 'service_name', 'service_type', 'status']),
    'fees' => Fee::where('schoolID', $schoolID)->orderBy('classID')->orderBy('display_order')->get([
        'feeID', 'classID', 'serviceID', 'fee_name', 'amount', 'duration', 'allow_installments', 'number_of_installments', 'bank_account_id', 'status',
    ]),
    'installment_count' => FeeInstallment::whereIn(
        'feeID',
        Fee::where('schoolID', $schoolID)->pluck('feeID')
    )->where('academic_yearID', $year->academic_yearID)->count(),
    'terms' => Term::where('schoolID', $schoolID)->where('academic_yearID', $year->academic_yearID)->orderBy('term_number')->get(['termID', 'term_name', 'term_number']),
];

echo json_encode($out, JSON_PRETTY_PRINT) . PHP_EOL;
