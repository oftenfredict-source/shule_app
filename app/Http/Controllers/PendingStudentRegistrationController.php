<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ParentModel;
use App\Models\PendingStudentRegistration;
use App\Models\School;
use App\Models\Student;
use App\Models\Subclass;
use App\Models\User;
use App\Services\SmsService;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PendingStudentRegistrationController extends Controller
{
    private function schoolId()
    {
        return Session::get('schoolID');
    }

    private function authorizeStaff(?Request $request = null)
    {
        $user = Session::get('user_type');
        if (!$user || !in_array($user, ['Admin', 'Staff'], true)) {
            if ($request && ($request->ajax() || $request->expectsJson() || $request->wantsJson())) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            return redirect()->route('login')->with('error', 'Unauthorized');
        }

        return null;
    }

    private function normalizePayload(Request $request): array
    {
        $data = $request->all();
        foreach ([
            'pendingID', 'middle_name', 'gender', 'date_of_birth', 'previous_level', 'previous_school',
            'intended_classID', 'intended_subclassID', 'intended_academic_yearID',
            'parent_first_name', 'parent_middle_name', 'parent_last_name', 'parent_gender',
            'parent_phone', 'parent_email', 'parent_relationship', 'phone', 'notes', 'subclassID',
            'pay_amount', 'payment_reference', 'payment_method',
        ] as $key) {
            if (!array_key_exists($key, $data)) {
                continue;
            }
            if (is_string($data[$key]) && trim($data[$key]) === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    public function index()
    {
        if ($redirect = $this->authorizeStaff()) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return redirect()->route('login')->with('error', 'School session missing.');
        }

        $pending = PendingStudentRegistration::with(['intendedClass', 'intendedSubclass', 'intendedAcademicYear'])
            ->where('schoolID', $schoolID)
            ->orderByRaw("CASE status WHEN 'Pending' THEN 1 WHEN 'PayLater' THEN 2 WHEN 'Paid' THEN 3 WHEN 'Confirmed' THEN 4 ELSE 5 END")
            ->orderByDesc('pendingID')
            ->get();

        $school = School::find($schoolID);
        $schoolType = $school->school_type ?? 'Secondary';
        $classes = ClassModel::where('schoolID', $schoolID)
            ->with(['subclasses' => function ($q) {
                $q->orderBy('subclass_name');
            }])
            ->get()
            ->sortBy(function ($class) use ($schoolType) {
                return $this->academicClassSortKey((string) $class->class_name, $schoolType);
            })
            ->values();

        $years = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->get();

        $currentYearNumber = $this->currentAcademicYearNumber((int) $schoolID);
        $nextYearNumber = $this->nextAcademicYearNumber((int) $schoolID);

        // Freeze target_year on older rows so it never slides when current year changes.
        $hasTargetYearCol = \Schema::hasColumn('pending_student_registrations', 'target_year');
        if ($hasTargetYearCol) {
            foreach ($pending as $row) {
                if ($row->status === 'Confirmed' || $row->target_year) {
                    continue;
                }
                $row->target_year = $this->freezeTargetYearForPending((int) $schoolID, $row);
                $row->save();
            }
        }

        $enrollFlags = [];
        $targetYears = [];
        $anyEnrollOpen = false;
        foreach ($pending as $row) {
            $targetYears[(int) $row->pendingID] = $this->pendingTargetYearNumber((int) $schoolID, $row);
            $can = in_array($row->status, ['Pending', 'Paid', 'PayLater'], true)
                && $this->canEnrollPendingNow((int) $schoolID, $row);
            $enrollFlags[(int) $row->pendingID] = $can;
            if ($can) {
                $anyEnrollOpen = true;
            }
        }

        return view('Admin.pending_student_registrations', [
            'pending' => $pending,
            'classes' => $classes,
            'years' => $years,
            'currentYearNumber' => $currentYearNumber,
            'nextYearNumber' => $nextYearNumber,
            'enrollFlags' => $enrollFlags,
            'targetYears' => $targetYears,
            'anyEnrollOpen' => $anyEnrollOpen,
            'pendingCount' => $pending->where('status', 'Pending')->count(),
            'paidCount' => $pending->where('status', 'Paid')->count(),
            'payLaterCount' => $pending->where('status', 'PayLater')->count(),
            'confirmedCount' => $pending->where('status', 'Confirmed')->count(),
        ]);
    }

    public function store(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $validated = validator($this->normalizePayload($request), [
                'first_name' => 'required|string|max:100',
                'middle_name' => 'nullable|string|max:100',
                'last_name' => 'required|string|max:100',
                'gender' => 'nullable|in:Male,Female,Other',
                'date_of_birth' => 'nullable|date',
                'previous_level' => 'nullable|string|max:50',
                'previous_school' => 'nullable|string|max:200',
                'intended_classID' => 'nullable|integer',
                'intended_subclassID' => 'nullable|integer',
                'intended_academic_yearID' => 'nullable|integer',
                'parent_first_name' => 'nullable|string|max:100',
                'parent_middle_name' => 'nullable|string|max:100',
                'parent_last_name' => 'nullable|string|max:100',
                'parent_gender' => 'nullable|in:Male,Female,Other',
                'parent_phone' => 'nullable|string|max:40',
                'parent_email' => 'nullable|email|max:150',
                'parent_relationship' => 'nullable|string|max:50',
                'phone' => 'nullable|string|max:40',
                'notes' => 'nullable|string|max:2000',
            ])->validate();

            if (!$this->ownsClassSubclassYear($schoolID, $validated)) {
                return response()->json(['success' => false, 'message' => 'Invalid class or academic year.'], 422);
            }

            // Stream is chosen later at Enroll — only class is captured at registration.
            $validated['intended_subclassID'] = null;

            $targetYear = $this->nextAcademicYearNumber((int) $schoolID);
            if (empty($validated['intended_academic_yearID']) && $targetYear) {
                $validated['intended_academic_yearID'] = $this->ensureAcademicYearIdForNumber(
                    (int) $schoolID,
                    $targetYear
                );
            }

            $createPayload = array_merge($validated, [
                'schoolID' => $schoolID,
                'status' => 'Pending',
                'created_by' => Session::get('userID') ?? Session::get('staffID'),
                'created_by_name' => Session::get('user_name') ?? Session::get('fullname') ?? Session::get('user_type'),
            ]);
            if (\Schema::hasColumn('pending_student_registrations', 'target_year')) {
                $createPayload['target_year'] = $targetYear;
            }

            $row = PendingStudentRegistration::create($createPayload);

            return response()->json([
                'success' => true,
                'message' => 'Pending registration saved. This does not affect enrolled student counts.',
                'pending' => ['pendingID' => $row->pendingID, 'full_name' => $row->full_name],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not save: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $validated = validator($this->normalizePayload($request), [
                'pendingID' => 'required|integer',
                'first_name' => 'required|string|max:100',
                'middle_name' => 'nullable|string|max:100',
                'last_name' => 'required|string|max:100',
                'gender' => 'nullable|in:Male,Female,Other',
                'date_of_birth' => 'nullable|date',
                'previous_level' => 'nullable|string|max:50',
                'previous_school' => 'nullable|string|max:200',
                'intended_classID' => 'nullable|integer',
                'intended_subclassID' => 'nullable|integer',
                'intended_academic_yearID' => 'nullable|integer',
                'parent_first_name' => 'nullable|string|max:100',
                'parent_middle_name' => 'nullable|string|max:100',
                'parent_last_name' => 'nullable|string|max:100',
                'parent_gender' => 'nullable|in:Male,Female,Other',
                'parent_phone' => 'nullable|string|max:40',
                'parent_email' => 'nullable|email|max:150',
                'parent_relationship' => 'nullable|string|max:50',
                'phone' => 'nullable|string|max:40',
                'notes' => 'nullable|string|max:2000',
            ])->validate();

            $row = PendingStudentRegistration::where('schoolID', $schoolID)
                ->where('pendingID', $validated['pendingID'])
                ->firstOrFail();

            if (!in_array($row->status, ['Pending', 'Paid', 'PayLater'], true)) {
                return response()->json(['success' => false, 'message' => 'Only pending/paid/pay-later records can be edited.'], 422);
            }

            if (!$this->ownsClassSubclassYear($schoolID, $validated)) {
                return response()->json(['success' => false, 'message' => 'Invalid class or academic year.'], 422);
            }

            // Stream is chosen later at Enroll — only class is kept at registration/edit.
            $validated['intended_subclassID'] = null;

            // Keep payment/status intact — payment is recorded on its own step.
            $row->update(collect($validated)->except('pendingID')->all());

            return response()->json([
                'success' => true,
                'message' => 'Pending registration updated.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not update: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function delete(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = validator($this->normalizePayload($request), [
            'pendingID' => 'required|integer',
        ])->validate();

        $row = PendingStudentRegistration::where('schoolID', $schoolID)
            ->where('pendingID', $validated['pendingID'])
            ->firstOrFail();

        if ($row->status === 'Confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Confirmed records cannot be deleted. The student is already enrolled.',
            ], 422);
        }

        $row->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pending registration removed.',
        ]);
    }

    public function downloadTemplate()
    {
        if ($redirect = $this->authorizeStaff()) {
            return $redirect;
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pending Students');

        $headers = [
            'A1' => 'first_name',
            'B1' => 'middle_name',
            'C1' => 'last_name',
            'D1' => 'gender',
            'E1' => 'date_of_birth',
            'F1' => 'previous_level',
            'G1' => 'previous_school',
            'H1' => 'intended_class_name',
            'I1' => 'intended_subclass_name',
            'J1' => 'parent_first_name',
            'K1' => 'parent_last_name',
            'L1' => 'parent_gender',
            'M1' => 'parent_phone',
            'N1' => 'parent_email',
            'O1' => 'parent_relationship',
            'P1' => 'phone',
            'Q1' => 'notes',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        $sheet->getStyle('A1:Q1')->getFont()->setBold(true);
        $sheet->getStyle('A1:Q1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('940000');
        $sheet->getStyle('A1:Q1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:Q1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Example row
        $sheet->setCellValue('A2', 'John');
        $sheet->setCellValue('B2', 'Juma');
        $sheet->setCellValue('C2', 'Mdoe');
        $sheet->setCellValue('D2', 'Male');
        $sheet->setCellValue('E2', '2012-05-15');
        $sheet->setCellValue('F2', 'Std 7');
        $sheet->setCellValue('G2', 'Example Primary');
        $sheet->setCellValue('H2', 'Form 1');
        $sheet->setCellValue('I2', 'A');
        $sheet->setCellValue('J2', 'Mary');
        $sheet->setCellValue('K2', 'Mdoe');
        $sheet->setCellValue('L2', 'Female');
        $sheet->setCellValue('M2', '2557XXXXXXXX');
        $sheet->setCellValue('N2', '');
        $sheet->setCellValue('O2', 'Mother');
        $sheet->setCellValue('P2', '');
        $sheet->setCellValue('Q2', 'Ready for next intake');

        $instructions = $spreadsheet->createSheet();
        $instructions->setTitle('Instructions');
        $instructions->setCellValue('A1', 'Pending Student Registration - Import Template');
        $instructions->setCellValue('A3', '1. Fill student rows on the "Pending Students" sheet.');
        $instructions->setCellValue('A4', '2. Required columns: first_name, last_name.');
        $instructions->setCellValue('A5', '3. gender: Male, Female, or Other.');
        $instructions->setCellValue('A6', '4. date_of_birth format: YYYY-MM-DD (e.g. 2012-05-15).');
        $instructions->setCellValue('A7', '5. previous_level examples: Std 7, Form 4, Other.');
        $instructions->setCellValue('A8', '6. intended_class_name / intended_subclass_name must match existing school classes (optional).');
        $instructions->setCellValue('A9', '7. Imported students stay PENDING - they do NOT count as enrolled students until Confirm.');
        $instructions->setCellValue('A10', '8. Delete the example row before importing.');
        $instructions->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $instructions->getColumnDimension('A')->setWidth(90);

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'pending_student_registration_template.xlsx';
        $temp = tempnam(sys_get_temp_dir(), 'pending_xlsx_');
        (new Xlsx($spreadsheet))->save($temp);

        return response()->download($temp, $filename)->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getSheetByName('Pending Students') ?: $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            if (count($rows) < 2) {
                return response()->json(['success' => false, 'message' => 'The file has no data rows.'], 422);
            }

            $headerRow = array_shift($rows);
            $map = [];
            foreach ($headerRow as $col => $label) {
                $key = strtolower(trim((string) $label));
                $key = str_replace([' ', '-'], '_', $key);
                if ($key !== '') {
                    $map[$key] = $col;
                }
            }

            if (!isset($map['first_name']) || !isset($map['last_name'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template must include first_name and last_name columns.',
                ], 422);
            }

            $classes = ClassModel::where('schoolID', $schoolID)->with('subclasses')->get();
            $created = 0;
            $skipped = 0;
            $errors = [];

            DB::beginTransaction();
            foreach ($rows as $index => $row) {
                $line = $index + 2;
                $get = function (string $field) use ($map, $row) {
                    if (!isset($map[$field])) {
                        return null;
                    }
                    $val = $row[$map[$field]] ?? null;
                    if (is_string($val)) {
                        $val = trim($val);
                    }
                    return ($val === '' || $val === null) ? null : $val;
                };

                $first = $get('first_name');
                $last = $get('last_name');
                if (!$first || !$last) {
                    $skipped++;
                    continue;
                }

                // Skip example-looking empty duplicates of template sample if identical note
                $className = $get('intended_class_name');
                $subclassName = $get('intended_subclass_name');
                $classID = null;
                $subclassID = null;
                if ($className) {
                    $class = $classes->first(function ($c) use ($className) {
                        return strcasecmp(trim($c->class_name), trim($className)) === 0;
                    });
                    if ($class) {
                        $classID = $class->classID;
                        if ($subclassName) {
                            $sub = $class->subclasses->first(function ($s) use ($subclassName) {
                                return strcasecmp(trim((string) $s->subclass_name), trim($subclassName)) === 0;
                            });
                            if ($sub) {
                                $subclassID = $sub->subclassID;
                            } else {
                                $errors[] = "Row {$line}: subclass \"{$subclassName}\" not found under {$className}.";
                            }
                        } else {
                            $firstSub = $class->subclasses->first();
                            $subclassID = $firstSub?->subclassID;
                        }
                    } else {
                        $errors[] = "Row {$line}: class \"{$className}\" not found.";
                    }
                }

                $gender = $get('gender');
                if ($gender && !in_array($gender, ['Male', 'Female', 'Other'], true)) {
                    $gender = null;
                }

                $dob = $get('date_of_birth');
                if ($dob && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $dob)) {
                    // Excel serial or other format - try parse
                    try {
                        $dob = \Carbon\Carbon::parse($dob)->toDateString();
                    } catch (\Throwable $e) {
                        $dob = null;
                        $errors[] = "Row {$line}: invalid date_of_birth.";
                    }
                }

                PendingStudentRegistration::create([
                    'schoolID' => $schoolID,
                    'first_name' => $first,
                    'middle_name' => $get('middle_name'),
                    'last_name' => $last,
                    'gender' => $gender,
                    'date_of_birth' => $dob,
                    'previous_level' => $get('previous_level'),
                    'previous_school' => $get('previous_school'),
                    'intended_classID' => $classID,
                    'intended_subclassID' => $subclassID,
                    'intended_academic_yearID' => $this->ensureAcademicYearIdForNumber(
                        (int) $schoolID,
                        $this->nextAcademicYearNumber((int) $schoolID)
                    ),
                    'target_year' => $this->nextAcademicYearNumber((int) $schoolID),
                    'parent_first_name' => $get('parent_first_name'),
                    'parent_last_name' => $get('parent_last_name'),
                    'parent_gender' => in_array($get('parent_gender'), ['Male', 'Female', 'Other'], true) ? $get('parent_gender') : null,
                    'parent_phone' => $get('parent_phone'),
                    'parent_email' => $get('parent_email'),
                    'parent_relationship' => $get('parent_relationship'),
                    'phone' => $get('phone'),
                    'notes' => $get('notes'),
                    'status' => 'Pending',
                    'created_by' => Session::get('userID') ?? Session::get('staffID'),
                    'created_by_name' => Session::get('user_name') ?? Session::get('fullname') ?? Session::get('user_type'),
                ]);
                $created++;
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Imported {$created} pending student(s). Skipped {$skipped} empty row(s). They are NOT enrolled yet.",
                'created' => $created,
                'skipped' => $skipped,
                'warnings' => $errors,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function recordPayment(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $payload = $this->normalizePayload($request);
            $payLater = filter_var($payload['pay_later'] ?? false, FILTER_VALIDATE_BOOLEAN);

            $rules = [
                'pendingID' => 'required|integer',
                'payment_reference' => 'nullable|string|max:120',
                'payment_method' => 'nullable|string|max:40',
            ];
            if ($payLater) {
                $rules['pay_amount'] = 'nullable|numeric|min:0';
            } else {
                $rules['pay_amount'] = 'required|numeric|min:0.01';
            }

            $validated = validator($payload, $rules)->validate();

            $row = PendingStudentRegistration::where('schoolID', $schoolID)
                ->where('pendingID', $validated['pendingID'])
                ->firstOrFail();

            if (!in_array($row->status, ['Pending', 'Paid', 'PayLater'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment can only be recorded before enrollment.',
                ], 422);
            }

            if ($payLater) {
                $payment = [
                    'pay_amount' => null,
                    'payment_method' => 'Pay Later',
                    'payment_reference' => isset($validated['payment_reference']) && trim((string) $validated['payment_reference']) !== ''
                        ? trim((string) $validated['payment_reference'])
                        : 'Parent confirmed admission — payment deferred',
                    'payment_recorded_at' => now(),
                ];
                $status = 'PayLater';
                $message = 'Marked as Pay Later. Parent confirmed admission; student can be enrolled without payment now.';
            } else {
                $payment = $this->applyPaymentFields([
                    'pay_amount' => $validated['pay_amount'],
                    'payment_reference' => $validated['payment_reference'] ?? null,
                    'payment_method' => $validated['payment_method'] ?? null,
                ]);
                $status = 'Paid';
                $message = 'Payment recorded. Student is marked Paid but not enrolled yet.';
            }

            $row->update(array_merge($payment, [
                'status' => $status,
            ]));

            $row->refresh();
            $row->loadMissing(['intendedClass', 'intendedSubclass', 'intendedAcademicYear']);

            $smsStatus = $this->notifyParentOfAdmissionConfirmation(
                (int) $schoolID,
                $row,
                $payLater
            );
            if ($smsStatus) {
                $message .= ' ' . $smsStatus;
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $status,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not record payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function confirmBatch(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = validator($this->normalizePayload($request), [
            'pendingIDs' => 'required|array|min:1',
            'pendingIDs.*' => 'integer',
            'subclassID' => 'required|integer',
        ])->validate();

        $ok = 0;
        $fail = [];
        foreach ($validated['pendingIDs'] as $id) {
            try {
                $result = $this->confirmPendingRecord(
                    (int) $schoolID,
                    (int) $id,
                    (int) $validated['subclassID']
                );
                if ($result['success']) {
                    $ok++;
                } else {
                    $fail[] = ['pendingID' => $id, 'message' => $result['message']];
                }
            } catch (\Throwable $e) {
                $fail[] = ['pendingID' => $id, 'message' => $e->getMessage()];
            }
        }

        return response()->json([
            'success' => $ok > 0,
            'message' => "Enrolled {$ok} student(s)." . (count($fail) ? ' ' . count($fail) . ' failed.' : ''),
            'confirmed' => $ok,
            'failed' => $fail,
        ]);
    }

    public function confirm(Request $request)
    {
        if ($redirect = $this->authorizeStaff($request)) {
            return $redirect;
        }

        $schoolID = $this->schoolId();
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $validated = validator($this->normalizePayload($request), [
                'pendingID' => 'required|integer',
                'subclassID' => 'required|integer',
            ])->validate();

            $result = $this->confirmPendingRecord(
                (int) $schoolID,
                (int) $validated['pendingID'],
                (int) $validated['subclassID']
            );

            $status = $result['success'] ? 200 : 422;

            return response()->json($result, $status);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function confirmPendingRecord(int $schoolID, int $pendingID, int $subclassID): array
    {
        $pending = PendingStudentRegistration::where('schoolID', $schoolID)
            ->where('pendingID', $pendingID)
            ->first();

        if (!$pending) {
            return ['success' => false, 'message' => 'Pending record not found.'];
        }

        if (!in_array($pending->status, ['Pending', 'Paid', 'PayLater'], true)) {
            return ['success' => false, 'message' => 'This record is already enrolled or cannot be enrolled.'];
        }

        $pending->loadMissing('intendedAcademicYear');
        if (!$this->canEnrollPendingNow($schoolID, $pending)) {
            $current = $this->currentAcademicYearNumber($schoolID);
            $target = $this->pendingTargetYearNumber($schoolID, $pending);
            return [
                'success' => false,
                'message' => "Enroll haijafunguliwa bado. Pending ni wa muhula {$target}. Sasa mko muhula {$current}. Badilisha mwaka wa masomo kuwa {$target} kisha enroll.",
            ];
        }

        $subclass = Subclass::with('class')
            ->where('subclassID', $subclassID)
            ->whereHas('class', fn ($q) => $q->where('schoolID', $schoolID))
            ->first();

        if (!$subclass) {
            return ['success' => false, 'message' => 'Invalid subclass selected.'];
        }

        // Stream must belong to the intended class chosen at registration.
        if ($pending->intended_classID && (int) $subclass->classID !== (int) $pending->intended_classID) {
            return [
                'success' => false,
                'message' => 'Chagua stream ya darasa alilochagua wakati wa usajili pekee.',
            ];
        }

        DB::beginTransaction();
        try {
            $parentID = $this->resolveOrCreateParentForPending($schoolID, $pending);

            $admissionNumber = $this->generateAdmissionNumber($schoolID);
            $fingerprintId = $this->generateFingerprintId($schoolID);

            $studentData = [
                'studentID' => (int) $fingerprintId,
                'schoolID' => $schoolID,
                'subclassID' => null,
                'parentID' => $parentID,
                'first_name' => $pending->first_name,
                'middle_name' => $pending->middle_name,
                'last_name' => $pending->last_name,
                'gender' => $pending->gender ?: 'Male',
                'admission_number' => $admissionNumber,
                'fingerprint_id' => $fingerprintId,
                'sent_to_device' => false,
                'admission_date' => now()->toDateString(),
                'status' => 'Active',
                'nationality' => 'Tanzanian',
                'registration_status' => 'Completed',
            ];

            if (\Schema::hasColumn('students', 'date_of_birth') && $pending->date_of_birth) {
                $studentData['date_of_birth'] = $pending->date_of_birth;
            }
            if (\Schema::hasColumn('students', 'phone') && $pending->phone) {
                $studentData['phone'] = $pending->phone;
            }

            $student = Student::create($studentData);

            $userEmail = $admissionNumber . '@student.local';
            $emailCounter = 1;
            while (User::where('email', $userEmail)->exists()) {
                $userEmail = $admissionNumber . '_' . $emailCounter . '@student.local';
                $emailCounter++;
            }

            User::create([
                'name' => $admissionNumber,
                'email' => $userEmail,
                'password' => Hash::make($pending->first_name),
                'user_type' => 'student',
                'fingerprint_id' => $fingerprintId,
            ]);

            app(StudentEnrollmentService::class)->enrollOnRegistration(
                $student,
                $schoolID,
                $subclass,
                'Confirmed from pending registration #' . $pending->pendingID
            );

            $confirmPayload = [
                'status' => 'Confirmed',
                'confirmed_studentID' => $student->studentID,
                'confirmed_at' => now(),
                'intended_classID' => $subclass->classID,
                'intended_subclassID' => $subclass->subclassID,
            ];

            $payNote = $this->formatPaymentNote($pending);
            if ($payNote !== '') {
                $existingNotes = trim((string) ($pending->notes ?? ''));
                $confirmPayload['notes'] = $existingNotes !== ''
                    ? ($existingNotes . "\n" . $payNote)
                    : $payNote;
            }

            $pending->update($confirmPayload);

            DB::commit();

            $smsStatus = $this->notifyParentOfEnrollment(
                $schoolID,
                $pending,
                $student,
                $subclass,
                $admissionNumber
            );

            $message = 'Student enrolled successfully.';
            if ($smsStatus) {
                $message .= ' ' . $smsStatus;
            }

            return [
                'success' => true,
                'message' => $message,
                'admission_number' => $admissionNumber,
                'studentID' => $student->studentID,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * SMS after Paid / Pay Later: child is confirmed for the upcoming term.
     */
    private function notifyParentOfAdmissionConfirmation(
        int $schoolID,
        PendingStudentRegistration $pending,
        bool $payLater
    ): ?string {
        $parentPhone = trim((string) ($pending->parent_phone ?? ''));
        if ($parentPhone === '') {
            return 'SMS haikutumwa: namba ya simu ya mzazi haipo.';
        }

        try {
            $school = School::find($schoolID);
            $schoolName = trim((string) ($school->school_name ?? 'Shule'));
            $studentName = trim((string) $pending->full_name) ?: 'mwanafunzi wako';
            $termLabel = $this->resolveUpcomingTermLabel($schoolID, $pending);
            $parentTitle = $this->parentGreeting($pending);

            if ($payLater) {
                $body = "{$parentTitle}, habari njema. "
                    . "{$studentName} amethibitishwa kwa muhula wa masomo {$termLabel} "
                    . "katika {$schoolName}. "
                    . 'Asante, karibu.';
            } else {
                $amount = $pending->pay_amount !== null
                    ? number_format((float) $pending->pay_amount, 0)
                    : null;
                $payBit = $amount !== null ? " Malipo TZS {$amount} yamepokelewa." : '';

                $body = "{$parentTitle}, habari njema. "
                    . "{$studentName} amethibitishwa kwa muhula wa masomo {$termLabel} "
                    . "katika {$schoolName}.{$payBit} "
                    . 'Asante, karibu.';
            }

            return $this->sendParentSms(
                $schoolID,
                $parentPhone,
                $body,
                $schoolName,
                'admission_confirmation',
                (int) $pending->pendingID
            );
        } catch (\Throwable $e) {
            Log::error('Parent admission confirmation SMS error: ' . $e->getMessage(), [
                'pendingID' => $pending->pendingID,
            ]);
            return 'SMS haikutumwa kwa mzazi kutokana na hitilafu ya mfumo.';
        }
    }

    /**
     * SMS after final Enroll into class.
     */
    private function notifyParentOfEnrollment(
        int $schoolID,
        PendingStudentRegistration $pending,
        Student $student,
        Subclass $subclass,
        string $admissionNumber
    ): ?string {
        $parentPhone = trim((string) ($pending->parent_phone ?? ''));
        if ($parentPhone === '') {
            return 'SMS haikutumwa: namba ya simu ya mzazi haipo.';
        }

        try {
            $school = School::find($schoolID);
            $schoolName = trim((string) ($school->school_name ?? 'Shule'));
            $studentName = trim(implode(' ', array_filter([
                $student->first_name,
                $student->middle_name,
                $student->last_name,
            ]))) ?: 'mwanafunzi wako';
            $termLabel = $this->resolveUpcomingTermLabel($schoolID, $pending);
            $parentTitle = $this->parentGreeting($pending);

            $body = "{$parentTitle}, habari njema. "
                . "{$studentName} ameandikishwa kikamilifu {$schoolName} "
                . "kwa muhula {$termLabel}. "
                . "Namba ya usajili: {$admissionNumber}. Asante, karibu.";

            return $this->sendParentSms(
                $schoolID,
                $parentPhone,
                $body,
                $schoolName,
                'enrollment',
                (int) $pending->pendingID
            );
        } catch (\Throwable $e) {
            Log::error('Parent enrollment SMS error: ' . $e->getMessage(), [
                'pendingID' => $pending->pendingID,
            ]);
            return 'SMS haikutumwa kwa mzazi kutokana na hitilafu ya mfumo.';
        }
    }

    /**
     * parents.phone is globally unique — always reuse an existing phone, never re-insert.
     */
    private function resolveOrCreateParentForPending(int $schoolID, PendingStudentRegistration $pending): ?int
    {
        $phone = preg_replace('/\D+/', '', (string) ($pending->parent_phone ?? '')) ?: null;
        $hasName = trim((string) ($pending->parent_first_name ?? '')) !== '';

        if (!$phone && !$hasName) {
            return null;
        }

        $parent = null;
        if ($phone) {
            // Exact match first (current school), then any school (unique key is global).
            $parent = ParentModel::where('schoolID', $schoolID)->where('phone', $phone)->first()
                ?: ParentModel::where('schoolID', $schoolID)->where('phone', $pending->parent_phone)->first()
                ?: ParentModel::where('phone', $phone)->first()
                ?: ParentModel::where('phone', $pending->parent_phone)->first();
        }

        if ($parent) {
            // Keep parent linked to this school when possible.
            if ((int) $parent->schoolID !== $schoolID) {
                // Do not move schoolID if parent already serves another school; just reuse ID.
            }
            return (int) $parent->parentID;
        }

        if (!$hasName) {
            return null;
        }

        try {
            $parent = ParentModel::create([
                'schoolID' => $schoolID,
                'first_name' => $pending->parent_first_name,
                'middle_name' => $pending->parent_middle_name,
                'last_name' => $pending->parent_last_name ?: $pending->last_name,
                'gender' => $pending->parent_gender ?: 'Female',
                'phone' => $phone ?: $pending->parent_phone,
                'email' => $pending->parent_email,
            ]);
            return (int) $parent->parentID;
        } catch (\Illuminate\Database\QueryException $e) {
            // Race / missed lookup on unique phone — reuse existing row.
            $existing = ParentModel::query()
                ->where(function ($q) use ($phone, $pending) {
                    if ($phone) {
                        $q->orWhere('phone', $phone);
                    }
                    if ($pending->parent_phone) {
                        $q->orWhere('phone', $pending->parent_phone);
                    }
                })
                ->first();
            if ($existing) {
                return (int) $existing->parentID;
            }
            throw $e;
        }
    }

    private function parentGreeting(PendingStudentRegistration $pending): string
    {
        $parentFirst = trim((string) ($pending->parent_first_name ?? ''));
        return $parentFirst !== '' ? ('Ndugu ' . $parentFirst) : 'Ndugu Mzazi/Mlezi';
    }

    /**
     * Pending = upcoming year. SMS must say next year (e.g. 2027), not current (2026).
     */
    private function resolveUpcomingTermLabel(int $schoolID, PendingStudentRegistration $pending): string
    {
        $target = $this->pendingTargetYearNumber($schoolID, $pending);
        if ($target) {
            $yearRow = $pending->intendedAcademicYear;
            if ($yearRow && $this->academicYearNumber($yearRow) === $target) {
                $label = trim((string) ($yearRow->year_name ?? ''));
                if ($label !== '' && !str_contains($label, (string) ($target - 1))) {
                    return $label;
                }
            }
            return (string) $target;
        }

        return 'utakaokuja';
    }

    private function academicYearNumber(?AcademicYear $year): ?int
    {
        if (!$year) {
            return null;
        }
        if (is_numeric($year->year)) {
            return (int) $year->year;
        }
        foreach ([(string) $year->year, (string) $year->year_name] as $raw) {
            if (preg_match('/(20\d{2})/', $raw, $m)) {
                return (int) $m[1];
            }
        }
        return null;
    }

    /**
     * Sort classes Form One → Form Six (and primary nursery/standards).
     */
    private function academicClassSortKey(string $className, string $schoolType = 'Secondary'): int
    {
        $name = strtolower($className);
        if (strcasecmp($schoolType, 'Primary') === 0) {
            if (str_contains($name, 'baby')) {
                return 1;
            }
            if (str_contains($name, 'mid')) {
                return 2;
            }
            if (str_contains($name, 'top')) {
                return 3;
            }
            if (str_contains($name, 'nursery')) {
                return 4;
            }
            if (str_contains($name, 'standard') || preg_match('/\bstd\b/', $name)) {
                preg_match('/\d+/', $name, $matches);
                return 10 + (int) ($matches[0] ?? 0);
            }
            return 100;
        }

        if (str_contains($name, 'pre') && str_contains($name, 'one')) {
            return 0;
        }
        if (str_contains($name, 'one') || preg_match('/\bform\s*1\b/', $name)) {
            return 1;
        }
        if (str_contains($name, 'two') || preg_match('/\bform\s*2\b/', $name)) {
            return 2;
        }
        if (str_contains($name, 'three') || preg_match('/\bform\s*3\b/', $name)) {
            return 3;
        }
        if (str_contains($name, 'four') || preg_match('/\bform\s*4\b/', $name)) {
            return 4;
        }
        if (str_contains($name, 'five') || preg_match('/\bform\s*5\b/', $name)) {
            return 5;
        }
        if (str_contains($name, 'six') || preg_match('/\bform\s*6\b/', $name)) {
            return 6;
        }

        return 200;
    }

    private function currentAcademicYearNumber(int $schoolID): ?int
    {
        $years = AcademicYear::where('schoolID', $schoolID)
            ->where('is_current', true)
            ->get();
        $nums = $years->map(fn (AcademicYear $y) => $this->academicYearNumber($y))->filter()->values();
        if ($nums->isNotEmpty()) {
            return (int) $nums->max();
        }

        $fallback = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('year')
            ->first();

        return $this->academicYearNumber($fallback);
    }

    private function nextAcademicYearNumber(int $schoolID): ?int
    {
        $current = $this->currentAcademicYearNumber($schoolID);
        return $current !== null ? $current + 1 : null;
    }

    private function pendingTargetYearNumber(int $schoolID, PendingStudentRegistration $pending): ?int
    {
        // Frozen at registration — never becomes current+1 again after year change.
        if (\Schema::hasColumn('pending_student_registrations', 'target_year') && $pending->target_year) {
            return (int) $pending->target_year;
        }

        $pending->loadMissing('intendedAcademicYear');
        $fromIntended = $this->academicYearNumber($pending->intendedAcademicYear);
        if ($fromIntended) {
            return $fromIntended;
        }

        return $this->freezeTargetYearForPending($schoolID, $pending);
    }

    private function freezeTargetYearForPending(int $schoolID, PendingStudentRegistration $pending): ?int
    {
        if ($pending->created_at) {
            return (int) $pending->created_at->format('Y') + 1;
        }

        return $this->nextAcademicYearNumber($schoolID);
    }

    private function canEnrollPendingNow(int $schoolID, PendingStudentRegistration $pending): bool
    {
        $current = $this->currentAcademicYearNumber($schoolID);
        $target = $this->pendingTargetYearNumber($schoolID, $pending);

        return $current !== null && $target !== null && $current >= $target;
    }

    private function findAcademicYearIdForNumber(int $schoolID, ?int $yearNumber): ?int
    {
        if (!$yearNumber) {
            return null;
        }

        $exact = AcademicYear::where('schoolID', $schoolID)
            ->where('year', $yearNumber)
            ->orderByDesc('academic_yearID')
            ->first();
        if ($exact) {
            return (int) $exact->academic_yearID;
        }

        $byName = AcademicYear::where('schoolID', $schoolID)
            ->where('year_name', 'like', '%' . $yearNumber . '%')
            ->where('year_name', 'not like', '%' . ($yearNumber - 1) . '/%')
            ->orderByDesc('academic_yearID')
            ->first();

        return $byName ? (int) $byName->academic_yearID : null;
    }

    /**
     * Ensure a real academic_years row exists for the frozen upcoming year (e.g. 2027).
     */
    private function ensureAcademicYearIdForNumber(int $schoolID, ?int $yearNumber): ?int
    {
        if (!$yearNumber) {
            return null;
        }

        $existing = $this->findAcademicYearIdForNumber($schoolID, $yearNumber);
        if ($existing) {
            return $existing;
        }

        try {
            $payload = [
                'schoolID' => $schoolID,
                'year' => $yearNumber,
                'year_name' => (string) $yearNumber,
                'is_current' => false,
            ];
            if (\Schema::hasColumn('academic_years', 'status')) {
                $payload['status'] = 'Inactive';
            }
            if (\Schema::hasColumn('academic_years', 'start_date')) {
                $payload['start_date'] = sprintf('%d-01-01', $yearNumber);
            }
            if (\Schema::hasColumn('academic_years', 'end_date')) {
                $payload['end_date'] = sprintf('%d-12-31', $yearNumber);
            }

            $created = AcademicYear::create($payload);
            return (int) $created->academic_yearID;
        } catch (\Throwable $e) {
            Log::warning('Could not auto-create upcoming academic year', [
                'schoolID' => $schoolID,
                'year' => $yearNumber,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    private function sendParentSms(
        int $schoolID,
        string $parentPhone,
        string $body,
        string $schoolName,
        string $context,
        int $pendingID
    ): string {
        $smsService = new SmsService();
        $message = $smsService->formatMessage($body, $schoolName);
        $result = $smsService->sendSms($parentPhone, $message, null, $schoolID);

        if (!empty($result['success'])) {
            return 'SMS imetumwa kwa mzazi (' . $parentPhone . ').';
        }

        Log::warning('Parent pending-student SMS failed', [
            'context' => $context,
            'pendingID' => $pendingID,
            'phone' => $parentPhone,
            'error' => $result['message'] ?? 'unknown',
        ]);

        return 'SMS haikutumwa kwa mzazi: ' . ($result['message'] ?? 'hitilafu');
    }

    private function applyPaymentFields(array $data): array
    {
        $amount = array_key_exists('pay_amount', $data) && $data['pay_amount'] !== null && $data['pay_amount'] !== ''
            ? round((float) $data['pay_amount'], 2)
            : null;

        return [
            'pay_amount' => $amount,
            'payment_reference' => isset($data['payment_reference']) && trim((string) $data['payment_reference']) !== ''
                ? trim((string) $data['payment_reference'])
                : null,
            'payment_method' => isset($data['payment_method']) && trim((string) $data['payment_method']) !== ''
                ? trim((string) $data['payment_method'])
                : null,
            'payment_recorded_at' => now(),
        ];
    }

    private function formatPaymentNote(PendingStudentRegistration $pending): string
    {
        if ($pending->status === 'PayLater' || strcasecmp((string) $pending->payment_method, 'Pay Later') === 0) {
            $parts = ['Pre-admission payment deferred (Pay Later)'];
            if ($pending->payment_reference) {
                $parts[] = 'note: ' . $pending->payment_reference;
            }
            return implode(' | ', $parts);
        }

        if ($pending->pay_amount === null && !$pending->payment_reference && !$pending->payment_method) {
            return '';
        }

        $parts = ['Pre-admission payment recorded'];
        if ($pending->pay_amount !== null) {
            $parts[] = 'amount: ' . number_format((float) $pending->pay_amount, 2);
        }
        if ($pending->payment_method) {
            $parts[] = 'method: ' . $pending->payment_method;
        }
        if ($pending->payment_reference) {
            $parts[] = 'ref: ' . $pending->payment_reference;
        }

        return implode(' | ', $parts);
    }

    private function ownsClassSubclassYear(int $schoolID, array $validated): bool
    {
        if (!empty($validated['intended_classID'])) {
            if (!ClassModel::where('schoolID', $schoolID)->where('classID', $validated['intended_classID'])->exists()) {
                return false;
            }
        }
        if (!empty($validated['intended_subclassID'])) {
            $ok = Subclass::where('subclassID', $validated['intended_subclassID'])
                ->whereHas('class', fn ($q) => $q->where('schoolID', $schoolID))
                ->exists();
            if (!$ok) {
                return false;
            }
        }
        if (!empty($validated['intended_academic_yearID'])) {
            if (!AcademicYear::where('schoolID', $schoolID)->where('academic_yearID', $validated['intended_academic_yearID'])->exists()) {
                return false;
            }
        }

        return true;
    }

    private function generateAdmissionNumber(int $schoolID): string
    {
        $school = School::find($schoolID);
        $currentYear = date('Y');
        $schoolNumber = $school->registration_number ?? ('SCH' . $schoolID);
        $prefix = $schoolNumber . '/';
        $suffix = '/' . $currentYear;

        $lastAdmissionNumber = Student::where('schoolID', $schoolID)
            ->where('admission_number', 'like', $prefix . '%' . $suffix)
            ->lockForUpdate()
            ->orderBy('admission_number', 'desc')
            ->value('admission_number');

        $sequence = 1;
        if ($lastAdmissionNumber && preg_match('/\/(\d+)\/' . $currentYear . '$/', $lastAdmissionNumber, $matches)) {
            $sequence = (int) $matches[1] + 1;
        }

        return $schoolNumber . '/' . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT) . '/' . $currentYear;
    }

    private function generateFingerprintId(int $schoolID): string
    {
        $attempts = 0;
        do {
            $attempts++;
            $fingerprintId = (string) random_int(100000, 999999999);
            $exists = Student::where('fingerprint_id', $fingerprintId)->exists()
                || Student::where('studentID', $fingerprintId)->exists();
            if (!$exists) {
                return $fingerprintId;
            }
        } while ($attempts < 100);

        throw new \RuntimeException('Unable to generate unique student ID.');
    }
}
