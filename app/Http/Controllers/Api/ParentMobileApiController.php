<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomePackageController;
use App\Http\Controllers\ParentsContoller;
use App\Http\Controllers\SubjectNoteController;
use App\Models\ParentModel;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\MobileApiTokenService;
use App\Services\ParentFingerprintPortalService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ParentMobileApiController extends Controller
{
    public function __construct(private MobileApiTokenService $tokens)
    {
    }

    public function me(Request $request)
    {
        $user = $request->attributes->get('mobile_user');
        $token = $request->attributes->get('mobile_token');
        $type = strtolower((string) $user->user_type);

        $data = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'user_type' => $user->user_type,
            ],
            'token_expires_at' => optional($token->expires_at)->toIso8601String(),
        ];

        if ($type === 'parent') {
            $parent = $request->attributes->get('mobile_parent');
            $data['parent'] = $this->parentPayload($parent);
            $data['school'] = $this->schoolPayload($parent->school ?? School::find($parent->schoolID));
            $data['children'] = $this->children($request)->map(fn (Student $student) => $this->studentPayload($student))->values();
        } elseif ($type === 'teacher') {
            $teacher = $request->attributes->get('mobile_teacher') ?: Teacher::find($token->teacherID);
            $data['teacher'] = $teacher ? [
                'id' => $teacher->id,
                'first_name' => $teacher->first_name,
                'last_name' => $teacher->last_name,
                'full_name' => trim($teacher->first_name . ' ' . $teacher->last_name),
                'employee_number' => $teacher->employee_number,
                'schoolID' => $teacher->schoolID,
            ] : null;
            $data['school'] = $teacher ? $this->schoolPayload(School::find($teacher->schoolID)) : null;
            $data['schoolID'] = $teacher ? (int) $teacher->schoolID : $token->schoolID;
            if ($teacher) {
                // Same menu/permission flags the website sidebar uses (roles, HOD, class teacher, badges, ...).
                $data['capabilities'] = app(TeacherMobileApiController::class)->capabilitiesPayload($teacher);
            }
        } elseif ($type === 'boardmember') {
            $member = $request->attributes->get('mobile_board_member');
            $data['board_member'] = app(BoardMobileApiController::class)->profilePayload($member);
            $data['school'] = $this->schoolPayload(School::find($member->schoolID));
            $data['schoolID'] = (int) $member->schoolID;
        } elseif ($type === 'watchman') {
            $watchman = $request->attributes->get('mobile_watchman');
            $data['watchman'] = app(WatchmanMobileApiController::class)->watchmanPayload($watchman);
            $data['school'] = $watchman
                ? $this->schoolPayload(School::find($watchman->schoolID))
                : null;
            $data['schoolID'] = $watchman ? (int) $watchman->schoolID : $token->schoolID;
        } else {
            $data['schoolID'] = $token->schoolID;
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function logout(Request $request)
    {
        $this->tokens->revokeFromRequest($request);

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $request->attributes->get('mobile_user');
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.',
            ], 422);
        }

        $user->password = $validated['password'];
        $user->save();

        $token = $request->attributes->get('mobile_token');
        $this->tokens->revokeOtherTokens((int) $user->id, (int) $token->id);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully.',
        ]);
    }

    public function dashboard(Request $request)
    {
        $raw = app(ApiController::class)->parentDashboard($request);
        $payload = $raw->getData(true);
        if (!($payload['success'] ?? false)) {
            return $raw;
        }

        $data = $payload['data'] ?? [];
        $data['result_cards'] = $this->shapeResultCards($data['recent_results'] ?? []);
        $data['statistics']['recent_results_count'] = count($data['result_cards']);
        $data['statistics']['recent_results_note'] = 'Tap a result_cards[] item and open /results with its open query.';

        // Full alerts: bell notifications + dashboard live alerts (exam published, attendance, upcoming).
        $bell = app(ParentsContoller::class)->headerNotifications();
        $bellPayload = $bell->getData(true);
        $bellItems = collect($bellPayload['notifications'] ?? [])->map(function ($n) {
            return [
                'id' => $n['id'] ?? null,
                'source' => $n['source'] ?? ($n['type'] ?? 'alert'),
                'type' => $n['type'] ?? 'alert',
                'title' => $n['title'] ?? null,
                'message' => $n['message'] ?? null,
                'icon' => $n['icon'] ?? 'bx-bell',
                'is_viewed' => (bool) ($n['is_viewed'] ?? false),
                'created_at' => $n['created_at'] ?? ($n['date'] ?? null),
                'screen' => $n['screen'] ?? null,
                'open' => $this->alertOpenParams($n),
            ];
        });

        $liveAlerts = collect($data['notifications'] ?? [])->map(function ($n, $i) {
            return [
                'id' => 'live_' . $i,
                'source' => $n['type'] ?? 'alert',
                'type' => $n['type'] ?? 'alert',
                'title' => $n['title'] ?? null,
                'message' => $n['message'] ?? null,
                'icon' => $n['icon'] ?? 'bi-bell',
                'is_viewed' => false,
                'created_at' => $n['date'] ?? null,
                'screen' => match ($n['type'] ?? '') {
                    'result' => 'results',
                    'attendance' => 'attendance',
                    'exam' => 'exams',
                    default => null,
                },
                'open' => null,
            ];
        });

        $data['alerts'] = $bellItems->concat($liveAlerts)->values();
        $data['alerts_unread'] = (int) ($bellPayload['unread'] ?? 0);
        $data['services'] = $this->serviceCards();
        $data['ui'] = [
            'services_layout' => 'cards',
            'result_cards_note' => 'Do not open bare GET /results. Use result_cards[].open query.',
            'alerts_note' => 'Show all alerts[]. Tap uses screen + open when present.',
        ];

        return response()->json([
            'success' => true,
            'message' => $payload['message'] ?? 'Parent dashboard data retrieved successfully',
            'data' => $data,
        ]);
    }

    /** GET /services — teacher-style service cards (website parent menu). */
    public function services(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'Services',
                'layout' => 'cards',
                'sections' => [
                    [
                        'key' => 'academics',
                        'title' => 'Academics and activities',
                        'cards' => collect($this->serviceCards())->where('section', 'academics')->values(),
                    ],
                    [
                        'key' => 'finance',
                        'title' => 'Finance',
                        'cards' => collect($this->serviceCards())->where('section', 'finance')->values(),
                    ],
                    [
                        'key' => 'account',
                        'title' => 'Account',
                        'cards' => collect($this->serviceCards())->where('section', 'account')->values(),
                    ],
                ],
                'cards' => $this->serviceCards(),
            ],
        ]);
    }

    public function childrenList(Request $request)
    {
        $parent = $request->attributes->get('mobile_parent');

        return response()->json([
            'success' => true,
            'data' => [
                'parent' => $this->parentPayload($parent),
                'children' => $this->children($request)->map(fn (Student $student) => $this->studentPayload($student))->values(),
            ],
        ]);
    }

    public function academicYears(Request $request)
    {
        $schoolID = (int) $request->attributes->get('mobile_school_id');
        $studentID = (int) ($request->input('student') ?: $request->input('studentID') ?: 0);
        if ($studentID > 0) {
            $this->ownedChild($request, $studentID);
        }

        $context = app(ParentsContoller::class)->mobileAcademicYearContext(
            $schoolID,
            $studentID > 0 ? $studentID : null
        );

        return response()->json([
            'success' => true,
            'message' => 'Academic years retrieved successfully',
            'data' => $context,
        ]);
    }

    public function publishedExams(Request $request)
    {
        return app(ParentsContoller::class)->getPublishedExams($request);
    }

    /**
     * GET /api/v1/parent/results/hub
     * Entry screen for web /parentResults: children, academic years, terms,
     * published exams, and ready-to-open result cards.
     */
    public function resultsHub(Request $request)
    {
        $studentParam = $request->query('student') ?? $request->query('studentID');
        $raw = app(ParentsContoller::class)->apiGetParentResults($request);
        $payload = $raw->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            return $raw;
        }

        $data = $payload['data'] ?? $payload;
        $students = collect($data['students'] ?? [])->values();
        $studentID = $studentParam
            ? (int) $studentParam
            : ($students->count() === 1 ? (int) ($students->first()['studentID'] ?? 0) : null);

        $exams = collect($data['examinations'] ?? $data['exams'] ?? [])->map(function ($e) {
            return [
                'examID' => (int) ($e['examID'] ?? 0),
                'exam_name' => $e['exam_name'] ?? 'Exam',
                'year' => isset($e['year']) ? (int) $e['year'] : null,
                'term' => $e['term'] ?? null,
                'academic_yearID' => isset($e['academic_yearID']) ? (int) $e['academic_yearID'] : null,
            ];
        })->values();

        // Build ready-to-open cards for published results
        $studentIds = $studentID ? [$studentID] : $students->pluck('studentID')->filter()->map(fn ($id) => (int) $id)->all();
        $cards = [];
        if (!empty($studentIds)) {
            $rows = DB::table('results')
                ->join('examinations', 'results.examID', '=', 'examinations.examID')
                ->join('students', 'results.studentID', '=', 'students.studentID')
                ->whereIn('results.studentID', $studentIds)
                ->where('results.parent_status', 'enabled')
                ->whereIn('results.status', ['allowed', 'approved'])
                ->select(
                    'results.studentID',
                    'students.first_name',
                    'students.last_name',
                    'examinations.examID',
                    'examinations.exam_name',
                    'examinations.term',
                    'examinations.year',
                    'examinations.academic_yearID',
                    DB::raw('COUNT(results.resultID) as subject_count'),
                    DB::raw('ROUND(AVG(results.marks), 1) as average_marks')
                )
                ->groupBy(
                    'results.studentID',
                    'students.first_name',
                    'students.last_name',
                    'examinations.examID',
                    'examinations.exam_name',
                    'examinations.term',
                    'examinations.year',
                    'examinations.academic_yearID'
                )
                ->orderByDesc('examinations.year')
                ->orderByDesc('examinations.examID')
                ->get();

            foreach ($rows as $r) {
                $q = array_filter([
                    'student' => (int) $r->studentID,
                    'exam' => (int) $r->examID,
                    'type' => 'exam',
                    'term' => $r->term,
                    'year' => $r->year ? (int) $r->year : null,
                    'academic_yearID' => $r->academic_yearID ? (int) $r->academic_yearID : null,
                ], fn ($v) => $v !== null && $v !== '');

                $cards[] = [
                    'studentID' => (int) $r->studentID,
                    'student_name' => trim(($r->first_name ?? '') . ' ' . ($r->last_name ?? '')),
                    'examID' => (int) $r->examID,
                    'exam_name' => $r->exam_name,
                    'term' => $r->term,
                    'year' => $r->year ? (int) $r->year : null,
                    'academic_yearID' => $r->academic_yearID ? (int) $r->academic_yearID : null,
                    'subject_count' => (int) $r->subject_count,
                    'average_marks' => $r->average_marks !== null ? (float) $r->average_marks : null,
                    'open' => $q,
                    'open_path' => '/results?' . http_build_query($q),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Student results hub ready',
            'data' => [
                'title' => 'Student Results',
                'web_path' => '/parentResults',
                'students' => $students,
                'selected_studentID' => $studentID,
                'academic_years' => $data['academic_years'] ?? [],
                'terms' => $data['terms'] ?? ['first_term', 'second_term'],
                'exams' => $exams,
                'result_cards' => $cards,
                'endpoints' => [
                    'academic_years' => 'GET /academic-years?student={studentID}',
                    'exams' => 'GET /exams?term={term}&academic_yearID={academic_yearID}',
                    'results' => 'GET /results?student={studentID}&exam={examID}&type=exam&term={term}&academic_yearID={academic_yearID}',
                    'term_report' => 'GET /results?student={studentID}&type=report&term={term}&academic_yearID={academic_yearID}',
                ],
            ],
        ]);
    }

    public function results(Request $request)
    {
        // Support common mobile aliases: studentID -> student, examID -> exam
        $merges = [];
        if (!$request->filled('student') && $request->filled('studentID')) {
            $merges['student'] = $request->query('studentID');
        }
        if (!$request->filled('exam') && $request->filled('examID')) {
            $merges['exam'] = $request->query('examID');
        }
        if (!$request->filled('type') && ($request->filled('exam') || $request->filled('examID'))) {
            $merges['type'] = 'exam';
        }
        if (!empty($merges)) {
            $request->merge($merges);
            $request->query->add($merges);
        }

        $raw = app(ParentsContoller::class)->apiGetParentResults($request);
        $payload = $raw->getData(true);
        if (!is_array($payload) || !($payload['success'] ?? false)) {
            return $raw;
        }

        if (isset($payload['data']) && is_array($payload['data'])) {
            $resultsList = $payload['data']['results'] ?? [];
            $termParam = $request->query('term');
            $typeParam = $request->query('type', 'exam');

            $enriched = [];
            foreach ($resultsList as $sheet) {
                $stu = $sheet['student'] ?? [];
                $ex = $sheet['exam'] ?? [];
                $sum = $sheet['summary'] ?? [];

                $studentName = trim(implode(' ', array_filter([
                    $stu['first_name'] ?? '',
                    $stu['middle_name'] ?? '',
                    $stu['last_name'] ?? '',
                ])));
                $avgMarks = isset($sum['average_marks']) ? (float) $sum['average_marks'] : 0.0;
                $div = $sum['total_division'] ?? null;
                $pts = isset($sum['total_points']) ? (int) $sum['total_points'] : null;
                $examDivision = $div;
                if ($div && $pts !== null && $pts > 0 && !str_contains((string) $div, '.')) {
                    $examDivision = $div . '.' . $pts;
                }

                $pdfQuery = array_filter([
                    'student' => $stu['studentID'] ?? null,
                    'exam' => $ex['examID'] ?? null,
                    'type' => $typeParam,
                    'term' => $termParam,
                    'year' => $ex['year'] ?? $request->query('year'),
                ], fn ($v) => $v !== null && $v !== '');

                $sum['student_name'] = $studentName;
                $sum['average'] = (int) round($avgMarks);
                $sum['exam_division'] = $examDivision;
                $sum['pdf_endpoint'] = 'GET /results/pdf?' . http_build_query($pdfQuery);
                $sheet['summary'] = $sum;

                $subjects = [];
                foreach ($sheet['subjects'] ?? [] as $sub) {
                    $m = $sub['marks'] ?? null;
                    $g = strtoupper(trim((string) ($sub['grade'] ?? '')));
                    if ($m === null || $m === '') {
                        $statusKey = 'incomplete';
                    } elseif ($g === 'F' || (is_numeric($m) && (float) $m < 30)) {
                        $statusKey = 'fail';
                    } else {
                        $statusKey = 'pass';
                    }
                    $sub['subject_name'] = $sub['subject']['subject_name'] ?? ($sub['subject_name'] ?? 'N/A');
                    $sub['marks_display'] = is_numeric($m) ? (int) round((float) $m) : $m;
                    $sub['status_key'] = $statusKey;
                    $subjects[] = $sub;
                }
                $sheet['subjects'] = $subjects;
                $enriched[] = $sheet;
            }

            $payload['data']['results'] = $enriched;
            $payload['data']['has_results'] = !empty($enriched);
            $payload['data']['colour_key'] = [
                ['key' => 'pass', 'label' => 'Pass', 'color' => '#198754'],
                ['key' => 'fail', 'label' => 'Fail', 'color' => '#dc3545'],
                ['key' => 'incomplete', 'label' => 'Incomplete', 'color' => '#ffc107'],
            ];
            $payload['data']['web_path'] = '/parentResults';
            $payload['data']['hub_path'] = '/results/hub';
        }

        return response()->json($payload, $raw->getStatusCode());
    }

    /**
     * GET /api/v1/parent/results/pdf
     * Downloads the Student Result PDF (same generator as website "Click here to save the results (PDF)").
     */
    public function resultsPdf(Request $request)
    {
        $parent = $request->attributes->get('mobile_parent');
        $studentID = (int) ($request->query('student') ?? $request->query('studentID') ?? 0);
        $examID = $request->query('exam') ?? $request->query('examID');
        $year = $request->query('year');
        $term = $request->query('term');
        $type = $request->query('type', 'exam');

        if (!$parent || !$studentID) {
            return response()->json(['success' => false, 'message' => 'student is required'], 422);
        }

        $owns = DB::table('students')
            ->where('studentID', $studentID)
            ->where('parentID', $parent->parentID)
            ->exists();

        if (!$owns) {
            return response()->json(['success' => false, 'message' => 'Student not found for this parent'], 403);
        }

        $pdfReq = Request::create('/admin/download-results-pdf', 'GET', array_filter([
            'option' => 'single',
            'studentID' => $studentID,
            'examID' => $examID,
            'type' => $type,
            'year' => $year,
            'term' => $term,
        ], fn ($v) => $v !== null && $v !== ''));

        return app(\App\Http\Controllers\ResultManagementController::class)->downloadPdf($pdfReq);
    }

    /**
     * GET /api/v1/parent/reports/hub
     * Entry screen for web /parentReport: children, academic years, terms, and published term report cards.
     */
    public function reportsHub(Request $request)
    {
        $parent = $request->attributes->get('mobile_parent');
        if (!$parent) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $schoolID = (int) $parent->schoolID;
        $students = DB::table('students')
            ->leftJoin('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
            ->leftJoin('classes', 'subclasses.classID', '=', 'classes.classID')
            ->where('students.parentID', $parent->parentID)
            ->where('students.schoolID', $schoolID)
            ->select(
                'students.studentID',
                'students.first_name',
                'students.last_name',
                'students.admission_number',
                'subclasses.classID',
                'classes.class_name',
                'subclasses.subclass_name'
            )
            ->orderBy('students.first_name')
            ->get();

        $published = DB::table('published_reports')
            ->where('schoolID', $schoolID)
            ->where('status', 'enabled')
            ->orderByDesc('year')
            ->get();

        $cards = [];
        foreach ($students as $stu) {
            foreach ($published as $pub) {
                if ((int) $pub->classID !== (int) $stu->classID) {
                    continue;
                }
                $q = [
                    'student' => (int) $stu->studentID,
                    'term' => $pub->term,
                    'year' => (int) $pub->year,
                ];
                $cards[] = [
                    'studentID' => (int) $stu->studentID,
                    'student_name' => trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? '')),
                    'class_name' => $stu->class_name,
                    'term' => $pub->term,
                    'term_label' => ucfirst(str_replace('_', ' ', (string) $pub->term)),
                    'year' => (int) $pub->year,
                    'open' => $q,
                    'open_path' => '/reports?' . http_build_query($q),
                    'pdf_path' => '/reports/pdf?' . http_build_query(array_merge($q, ['type' => 'report'])),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Term reports hub ready',
            'data' => [
                'title' => 'Term Report',
                'web_path' => '/parentReport',
                'students' => $students->map(fn ($s) => [
                    'studentID' => (int) $s->studentID,
                    'student_name' => trim(($s->first_name ?? '') . ' ' . ($s->last_name ?? '')),
                    'admission_number' => $s->admission_number,
                    'class' => $s->class_name,
                    'subclass' => $s->subclass_name,
                ])->values(),
                'terms' => ['first_term', 'second_term'],
                'report_cards' => $cards,
            ],
        ]);
    }

    /**
     * GET /api/v1/parent/reports?student={studentID}&term=first_term&year=2026
     * Full Term Report matching web /parentReport.
     */
    public function termReport(Request $request)
    {
        $parent = $request->attributes->get('mobile_parent');
        if (!$parent) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $schoolID = (int) $parent->schoolID;
        $studentID = (int) ($request->query('student') ?? $request->query('studentID') ?? 0);
        $term = (string) ($request->query('term') ?: 'first_term');
        $year = (int) ($request->query('year') ?: date('Y'));

        if (!$studentID) {
            return response()->json(['success' => false, 'message' => 'student is required'], 422);
        }

        $student = DB::table('students')
            ->leftJoin('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
            ->leftJoin('classes', 'subclasses.classID', '=', 'classes.classID')
            ->where('students.studentID', $studentID)
            ->where('students.parentID', $parent->parentID)
            ->where('students.schoolID', $schoolID)
            ->select(
                'students.studentID',
                'students.first_name',
                'students.middle_name',
                'students.last_name',
                'students.admission_number',
                'students.subclassID',
                'subclasses.classID',
                'classes.class_name',
                'subclasses.subclass_name'
            )
            ->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found for this parent'], 404);
        }

        $definition = \App\Models\TermReportDefinition::where('schoolID', $schoolID)
            ->where('year', $year)
            ->where('term', $term)
            ->first();

        $isPublished = \App\Models\PublishedReport::where('schoolID', $schoolID)
            ->where('classID', $student->classID)
            ->where('term', $term)
            ->where('year', $year)
            ->where('status', 'enabled')
            ->exists();

        if (!$definition || !$isPublished) {
            return response()->json([
                'success' => false,
                'error_code' => 'report_not_published',
                'message' => 'No report has been published for this term.',
            ], 404);
        }

        $examIds = is_array($definition->exam_ids) ? $definition->exam_ids : [];
        if (empty($examIds)) {
            $examIds = DB::table('examinations')
                ->where('schoolID', $schoolID)
                ->where('year', $year)
                ->where('term', $term)
                ->pluck('examID')
                ->all();
        }

        $rows = DB::table('results')
            ->join('class_subjects', 'results.class_subjectID', '=', 'class_subjects.class_subjectID')
            ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
            ->where('results.studentID', $studentID)
            ->whereIn('results.examID', $examIds)
            ->where('results.parent_status', 'enabled')
            ->whereIn('results.status', ['allowed', 'approved'])
            ->select(
                'school_subjects.subjectID',
                'school_subjects.subject_name',
                DB::raw('ROUND(AVG(results.marks), 1) as avg_marks'),
                DB::raw('MAX(results.grade) as grade'),
                DB::raw('MAX(results.remark) as remark')
            )
            ->groupBy('school_subjects.subjectID', 'school_subjects.subject_name')
            ->orderBy('school_subjects.subject_name')
            ->get();

        $totalMarks = 0.0;
        $points = [];
        $subjects = [];
        foreach ($rows as $r) {
            $m = $r->avg_marks !== null ? (float) $r->avg_marks : null;
            if ($m !== null) {
                $totalMarks += $m;
            }
            $g = strtoupper(trim((string) ($r->grade ?? '')));
            if ($g === '' && $m !== null) {
                $g = $m >= 75 ? 'A' : ($m >= 65 ? 'B' : ($m >= 45 ? 'C' : ($m >= 30 ? 'D' : 'F')));
            }
            $pt = match ($g) {
                'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'F' => 5, default => null,
            };
            if ($pt !== null) {
                $points[] = $pt;
            }
            $statusKey = ($m === null) ? 'incomplete' : (($g === 'F' || $m < 30) ? 'fail' : 'pass');
            $subjects[] = [
                'subjectID' => (int) $r->subjectID,
                'subject_name' => $r->subject_name,
                'marks' => $m,
                'marks_display' => $m !== null ? (int) round($m) : null,
                'grade' => $g ?: '-',
                'remark' => $r->remark ?: ($g === 'A' ? 'Excellent' : ($g === 'B' ? 'Very Good' : ($g === 'C' ? 'Good' : 'Satisfactory'))),
                'status_key' => $statusKey,
            ];
        }

        $subjectCount = count($subjects);
        $avgMarks = $subjectCount > 0 ? round($totalMarks / $subjectCount, 1) : 0.0;
        sort($points);
        $bestSeven = array_slice($points, 0, min(7, count($points)));
        $totalPoints = array_sum($bestSeven);
        $divRoman = $totalPoints > 0
            ? ($totalPoints <= 17 ? 'I' : ($totalPoints <= 21 ? 'II' : ($totalPoints <= 25 ? 'III' : ($totalPoints <= 33 ? 'IV' : '0'))))
            : null;
        $examDivision = ($divRoman !== null && $totalPoints > 0) ? ($divRoman . '.' . $totalPoints) : null;

        // Position within subclass for these exams
        $peerAverages = DB::table('results')
            ->join('students', 'results.studentID', '=', 'students.studentID')
            ->where('students.subclassID', $student->subclassID)
            ->whereIn('results.examID', $examIds)
            ->whereIn('results.status', ['allowed', 'approved'])
            ->select('results.studentID', DB::raw('AVG(results.marks) as avg_m'))
            ->groupBy('results.studentID')
            ->orderByDesc('avg_m')
            ->get();

        $position = null;
        foreach ($peerAverages as $idx => $peer) {
            if ((int) $peer->studentID === $studentID) {
                $position = $idx + 1;
                break;
            }
        }

        $studentName = trim(implode(' ', array_filter([
            $student->first_name ?? '',
            $student->middle_name ?? '',
            $student->last_name ?? '',
        ])));

        $pdfQuery = http_build_query([
            'student' => $studentID,
            'type' => 'report',
            'term' => $term,
            'year' => $year,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Term report retrieved successfully',
            'data' => [
                'title' => 'Term Report',
                'web_path' => '/parentReport',
                'term' => $term,
                'term_label' => ucfirst(str_replace('_', ' ', $term)),
                'year' => $year,
                'school_closing_date' => $definition->school_closing_date ? $definition->school_closing_date->format('Y-m-d') : null,
                'school_opening_date' => $definition->school_opening_date ? $definition->school_opening_date->format('Y-m-d') : null,
                'colour_key' => [
                    ['key' => 'pass', 'label' => 'Pass', 'color' => '#198754'],
                    ['key' => 'fail', 'label' => 'Fail', 'color' => '#dc3545'],
                    ['key' => 'incomplete', 'label' => 'Incomplete', 'color' => '#ffc107'],
                ],
                'student' => [
                    'studentID' => $studentID,
                    'student_name' => $studentName,
                    'admission_number' => $student->admission_number,
                    'class' => $student->class_name,
                    'subclass' => $student->subclass_name,
                ],
                'summary' => [
                    'student_name' => $studentName,
                    'subject_count' => $subjectCount,
                    'total_marks' => (int) round($totalMarks),
                    'average' => (int) round($avgMarks),
                    'average_marks' => $avgMarks,
                    'total_points' => $totalPoints,
                    'exam_division' => $examDivision,
                    'position' => $position,
                    'total_students' => $peerAverages->count(),
                    'pdf_endpoint' => 'GET /reports/pdf?' . $pdfQuery,
                ],
                'subjects' => $subjects,
            ],
        ]);
    }

    public function attendance(Request $request)
    {
        return app(ParentsContoller::class)->apiGetParentAttendance($request);
    }

    public function attendanceOverview(Request $request)
    {
        return $this->monthOverview($request, 'system');
    }

    public function attendanceCalendar(Request $request, int $studentID)
    {
        return $this->monthCalendar($request, $studentID, 'system');
    }

    public function fingerprintOverview(Request $request)
    {
        return $this->monthOverview($request, 'fingerprint');
    }

    public function fingerprintCalendar(Request $request, int $studentID)
    {
        return $this->monthCalendar($request, $studentID, 'fingerprint');
    }

    public function payments(Request $request)
    {
        $raw = app(ParentsContoller::class)->apiGetParentPayments($request);
        $payload = $raw->getData(true);
        if (!($payload['success'] ?? false)) {
            return $raw;
        }

        $data = $payload['data'] ?? $payload;
        $children = collect($data['students'] ?? $data['children'] ?? [])->map(function ($s) {
            if (is_array($s)) {
                return [
                    'studentID' => (int) ($s['studentID'] ?? 0),
                    'label' => $s['full_name'] ?? trim(($s['first_name'] ?? '') . ' ' . ($s['last_name'] ?? '')),
                ];
            }

            return [
                'studentID' => (int) ($s->studentID ?? 0),
                'label' => trim(($s->first_name ?? '') . ' ' . ($s->last_name ?? '')),
            ];
        })->values();

        $years = collect($data['available_years'] ?? $data['years'] ?? [])->map(function ($y) {
            return is_array($y)
                ? ['value' => $y['year'] ?? $y['calendar_year'] ?? $y['value'] ?? $y, 'label' => (string) ($y['label'] ?? $y['year'] ?? $y)]
                : ['value' => $y, 'label' => (string) $y];
        })->values();

        $data['filter_ui'] = [
            'icon' => 'filter',
            'label' => 'Filter',
            'presentation' => 'bottom_sheet',
            'note' => 'Show a filter icon on Make Payment. On tap, open a bottom sheet (bottom navigation sheet) with these fields, then reload GET /payments with query params.',
            'fields' => [
                [
                    'key' => 'student',
                    'label' => 'Child',
                    'type' => 'select',
                    'query_param' => 'student',
                    'options' => $children->prepend(['studentID' => null, 'label' => 'All children'])->values(),
                ],
                [
                    'key' => 'year',
                    'label' => 'Year',
                    'type' => 'select',
                    'query_param' => 'year',
                    'options' => $years,
                ],
                [
                    'key' => 'fee_type',
                    'label' => 'Fee type',
                    'type' => 'select',
                    'query_param' => 'fee_type',
                    'options' => [
                        ['value' => '', 'label' => 'All'],
                        ['value' => 'tuition', 'label' => 'Tuition'],
                        ['value' => 'other', 'label' => 'Other'],
                    ],
                ],
                [
                    'key' => 'search',
                    'label' => 'Search',
                    'type' => 'text',
                    'query_param' => 'search',
                    'placeholder' => 'Name or admission number',
                ],
            ],
            'apply_path' => '/payments',
            'apply_method' => 'GET',
        ];

        return response()->json([
            'success' => true,
            'message' => $payload['message'] ?? 'Payments retrieved successfully',
            'data' => $data,
        ]);
    }

    public function feesSummary(Request $request)
    {
        return app(ParentsContoller::class)->apiGetParentFeesSummary($request);
    }

    public function requestControlNumber(Request $request, int $studentID)
    {
        return app(ParentsContoller::class)->request_control_number($request, $studentID);
    }

    public function subjects(Request $request, int $studentID)
    {
        $this->ownedChild($request, $studentID, true);

        return app(ParentsContoller::class)->getStudentSubjects($studentID);
    }

    public function electSubject(Request $request)
    {
        return app(ParentsContoller::class)->electSubject($request);
    }

    public function deselectSubject(Request $request)
    {
        return app(ParentsContoller::class)->deselectSubject($request);
    }

    public function learningChildren(Request $request)
    {
        $request->merge([
            'kind' => $this->learningKind($request),
        ]);

        return app(SubjectNoteController::class)->parentIndex($request);
    }

    public function learningSubjects(Request $request, int $studentID)
    {
        $request->merge([
            'kind' => $this->learningKind($request),
        ]);

        return app(SubjectNoteController::class)->parentChildSubjects($request, $studentID);
    }

    public function learningNotes(Request $request, int $studentID, int $classSubjectID)
    {
        $request->merge([
            'kind' => $this->learningKind($request),
        ]);

        return app(SubjectNoteController::class)->parentSubjectNotes($request, $studentID, $classSubjectID);
    }

    public function noteFile(Request $request, int $noteID)
    {
        $notes = app(SubjectNoteController::class);

        return $request->boolean('inline')
            ? $notes->viewFile($noteID)
            : $notes->downloadFile($noteID);
    }

    public function pastPaperChildren(Request $request)
    {
        $request->merge(['kind' => 'past_paper']);
        $request->query->set('kind', 'past_paper');

        return $this->learningChildren($request);
    }

    public function pastPaperSubjects(Request $request, int $studentID)
    {
        $request->merge(['kind' => 'past_paper']);
        $request->query->set('kind', 'past_paper');

        return app(SubjectNoteController::class)->parentChildSubjects($request, $studentID);
    }

    public function pastPaperList(Request $request, int $studentID, int $classSubjectID)
    {
        $request->merge(['kind' => 'past_paper']);
        $request->query->set('kind', 'past_paper');

        return app(SubjectNoteController::class)->parentSubjectNotes($request, $studentID, $classSubjectID);
    }

    public function noteChildren(Request $request)
    {
        $request->merge(['kind' => 'note']);
        $request->query->set('kind', 'note');

        return $this->learningChildren($request);
    }

    public function noteSubjects(Request $request, int $studentID)
    {
        $request->merge(['kind' => 'note']);
        $request->query->set('kind', 'note');

        return app(SubjectNoteController::class)->parentChildSubjects($request, $studentID);
    }

    public function noteList(Request $request, int $studentID, int $classSubjectID)
    {
        $request->merge(['kind' => 'note']);
        $request->query->set('kind', 'note');

        return app(SubjectNoteController::class)->parentSubjectNotes($request, $studentID, $classSubjectID);
    }

    public function homePackages(Request $request)
    {
        $raw = app(HomePackageController::class)->parentIndex();
        if (!($raw instanceof \Illuminate\Http\JsonResponse)) {
            return $raw;
        }
        $payload = $raw->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            return $raw;
        }

        $holidays = collect($payload['data']['holidays'] ?? [])->map(function ($h) use ($request) {
            $hid = (int) ($h['holidayID'] ?? 0);
            $start = !empty($h['start_date']) ? Carbon::parse($h['start_date'])->format('d/m/Y') : null;
            $end = !empty($h['end_date']) ? Carbon::parse($h['end_date'])->format('d/m/Y') : null;
            $dates = ($start && $end) ? ($start . ' - ' . $end) : ($start ?: $end);

            $sub = app(HomePackageController::class)->parentHolidayPackages($request, $hid);
            $count = ($sub instanceof \Illuminate\Http\JsonResponse)
                ? count(($sub->getData(true)['packages'] ?? []))
                : 0;

            return array_merge($h, [
                'dates' => $dates,
                'package_count' => $count,
                'package_count_label' => $count . ' ' . ($count === 1 ? 'Home Package' : 'Home Packages'),
                'open_path' => '/home-packages/holidays/' . $hid,
            ]);
        })->values();

        $payload['data']['title'] = 'Home Packages';
        $payload['data']['web_path'] = '/parentHomePackages';
        $payload['data']['holidays'] = $holidays;

        return response()->json($payload, $raw->getStatusCode());
    }

    public function holidayPackages(Request $request, int $holidayID)
    {
        $raw = app(HomePackageController::class)->parentHolidayPackages($request, $holidayID);
        if (!($raw instanceof \Illuminate\Http\JsonResponse)) {
            return $raw;
        }
        $payload = $raw->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            return $raw;
        }

        $packages = collect($payload['packages'] ?? [])->map(function ($p) {
            $id = (int) ($p['home_packageID'] ?? 0);
            $subj = trim((string) ($p['subject_name'] ?? ''));
            $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $subj), 0, 2));

            return array_merge($p, [
                'subject_initials' => $initials !== '' ? $initials : 'HP',
                'actions' => [
                    'view' => 'GET /files/home-packages/' . $id . '?inline=1',
                    'download' => 'GET /files/home-packages/' . $id,
                ],
            ]);
        })->values();

        $count = $packages->count();
        if (isset($payload['holiday']) && is_array($payload['holiday'])) {
            $payload['holiday']['package_count'] = $count;
            $payload['holiday']['package_count_label'] = $count . ' ' . ($count === 1 ? 'Home Package' : 'Home Packages');
        }

        // Also include parent's children so mobile can step Holiday -> Child -> Subjects -> Packages
        $parent = $request->attributes->get('mobile_parent');
        $students = [];
        if ($parent) {
            $students = DB::table('students')
                ->leftJoin('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
                ->leftJoin('classes', 'subclasses.classID', '=', 'classes.classID')
                ->where('students.parentID', $parent->parentID)
                ->select(
                    'students.studentID',
                    'students.first_name',
                    'students.last_name',
                    'students.admission_number',
                    'classes.class_name',
                    'subclasses.subclass_name'
                )
                ->orderBy('students.first_name')
                ->get()
                ->map(fn ($s) => [
                    'studentID' => (int) $s->studentID,
                    'student_name' => trim(($s->first_name ?? '') . ' ' . ($s->last_name ?? '')),
                    'admission_number' => $s->admission_number,
                    'class_label' => trim(($s->class_name ?? '') . (($s->class_name && $s->subclass_name) ? ' - ' : '') . ($s->subclass_name ?? '')),
                    'subjects_path' => '/home-packages/holidays/' . $holidayID . '/students/' . (int) $s->studentID . '/subjects',
                ])
                ->values()
                ->all();
        }

        $payload['students'] = $students;
        $payload['package_count'] = $count;
        $payload['package_count_label'] = $count . ' ' . ($count === 1 ? 'Home Package' : 'Home Packages');
        $payload['packages'] = $packages;

        return response()->json($payload, $raw->getStatusCode());
    }

    /**
     * GET /api/v1/parent/home-packages/holidays/{holidayID}/students/{studentID}/subjects
     * Step 3: Child's subjects with home package count + teacher name for the selected holiday.
     */
    public function holidayStudentSubjects(Request $request, int $holidayID, int $studentID)
    {
        $parent = $request->attributes->get('mobile_parent');
        if (!$parent) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $student = DB::table('students')
            ->leftJoin('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
            ->leftJoin('classes', 'subclasses.classID', '=', 'classes.classID')
            ->where('students.studentID', $studentID)
            ->where('students.parentID', $parent->parentID)
            ->select(
                'students.studentID',
                'students.first_name',
                'students.last_name',
                'students.subclassID',
                'classes.class_name',
                'subclasses.subclass_name'
            )
            ->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found for this parent'], 404);
        }

        $holiday = DB::table('holidays')->where('holidayID', $holidayID)->first();
        if (!$holiday) {
            return response()->json(['success' => false, 'message' => 'Holiday not found'], 404);
        }

        $counts = DB::table('home_packages')
            ->where('holidayID', $holidayID)
            ->select('class_subjectID', DB::raw('COUNT(*) as cnt'))
            ->groupBy('class_subjectID')
            ->pluck('cnt', 'class_subjectID');

        $subjects = DB::table('class_subjects')
            ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
            ->leftJoin('teachers', 'class_subjects.teacherID', '=', 'teachers.id')
            ->where('class_subjects.subclassID', $student->subclassID)
            ->where('class_subjects.status', 'Active')
            ->select(
                'class_subjects.class_subjectID',
                'school_subjects.subjectID',
                'school_subjects.subject_name',
                'school_subjects.subject_code',
                'teachers.first_name as teacher_first',
                'teachers.last_name as teacher_last'
            )
            ->orderBy('school_subjects.subject_name')
            ->get()
            ->map(function ($row) use ($counts, $holidayID, $studentID) {
                $csId = (int) $row->class_subjectID;
                $cnt = (int) ($counts[$csId] ?? 0);
                $subj = trim((string) ($row->subject_name ?? ''));
                $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $subj), 0, 2));

                return [
                    'class_subjectID' => $csId,
                    'subjectID' => (int) $row->subjectID,
                    'subject_initials' => $initials !== '' ? $initials : 'SB',
                    'subject_name' => $subj,
                    'subject_code' => $row->subject_code,
                    'teacher_name' => trim(($row->teacher_first ?? '') . ' ' . ($row->teacher_last ?? '')) ?: null,
                    'package_count' => $cnt,
                    'open_path' => '/home-packages/holidays/' . $holidayID . '/students/' . $studentID . '/subjects/' . $csId,
                ];
            })
            ->values();

        $start = !empty($holiday->start_date) ? Carbon::parse($holiday->start_date)->format('d/m/Y') : null;
        $end = !empty($holiday->end_date) ? Carbon::parse($holiday->end_date)->format('d/m/Y') : null;

        return response()->json([
            'success' => true,
            'holiday' => [
                'holidayID' => (int) $holiday->holidayID,
                'holiday_name' => $holiday->holiday_name,
                'dates' => ($start && $end) ? ($start . ' - ' . $end) : ($start ?: $end),
            ],
            'student' => [
                'studentID' => (int) $student->studentID,
                'student_name' => trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')),
                'class_label' => trim(($student->class_name ?? '') . (($student->class_name && $student->subclass_name) ? ' - ' : '') . ($student->subclass_name ?? '')),
            ],
            'subjects' => $subjects,
        ]);
    }

    /**
     * GET /api/v1/parent/home-packages/holidays/{holidayID}/students/{studentID}/subjects/{classSubjectID}
     * Step 4: Home packages for one holiday + child + subject (view & download).
     */
    public function holidaySubjectPackages(Request $request, int $holidayID, int $studentID, int $classSubjectID)
    {
        $parent = $request->attributes->get('mobile_parent');
        if (!$parent) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $owns = DB::table('students')
            ->where('studentID', $studentID)
            ->where('parentID', $parent->parentID)
            ->exists();

        if (!$owns) {
            return response()->json(['success' => false, 'message' => 'Student not found for this parent'], 404);
        }

        $raw = app(HomePackageController::class)->parentHolidayPackages($request, $holidayID);
        if (!($raw instanceof \Illuminate\Http\JsonResponse)) {
            return $raw;
        }
        $payload = $raw->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            return $raw;
        }

        $subjectRow = DB::table('class_subjects')
            ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
            ->where('class_subjects.class_subjectID', $classSubjectID)
            ->select('school_subjects.subject_name', 'school_subjects.subject_code')
            ->first();

        $allowedIds = DB::table('home_packages')
            ->where('holidayID', $holidayID)
            ->where('class_subjectID', $classSubjectID)
            ->pluck('home_packageID')
            ->map(fn ($id) => (int) $id)
            ->all();

        $packages = collect($payload['packages'] ?? [])
            ->filter(fn ($p) => in_array((int) ($p['home_packageID'] ?? 0), $allowedIds, true))
            ->map(function ($p) {
                $id = (int) ($p['home_packageID'] ?? 0);
                $subj = trim((string) ($p['subject_name'] ?? ''));
                $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $subj), 0, 2));

                return array_merge($p, [
                    'subject_initials' => $initials !== '' ? $initials : 'HP',
                    'actions' => [
                        'view' => 'GET /files/home-packages/' . $id . '?inline=1',
                        'download' => 'GET /files/home-packages/' . $id,
                    ],
                ]);
            })
            ->values();

        return response()->json([
            'success' => true,
            'holiday' => $payload['holiday'] ?? ['holidayID' => $holidayID],
            'studentID' => $studentID,
            'subject' => [
                'class_subjectID' => $classSubjectID,
                'subject_name' => $subjectRow->subject_name ?? null,
                'subject_code' => $subjectRow->subject_code ?? null,
            ],
            'package_count' => $packages->count(),
            'package_count_label' => $packages->count() . ' ' . ($packages->count() === 1 ? 'Home Package' : 'Home Packages'),
            'packages' => $packages,
        ]);
    }

    public function homePackageFile(Request $request, int $homePackageID)
    {
        $packages = app(HomePackageController::class);

        return $request->boolean('inline')
            ? $packages->viewFile($homePackageID)
            : $packages->downloadFile($homePackageID);
    }

    public function notifications(Request $request)
    {
        return app(ParentsContoller::class)->headerNotifications();
    }

    public function markNotificationsRead(Request $request)
    {
        return app(ParentsContoller::class)->markHeaderNotificationsRead($request);
    }

    public function permissions(Request $request)
    {
        $parentID = (int) $request->attributes->get('mobile_parent_id');
        $schoolID = (int) $request->attributes->get('mobile_school_id');
        $students = Student::where('schoolID', $schoolID)
            ->where('parentID', $parentID)
            ->where('status', 'Active')
            ->orderBy('first_name')
            ->get();

        $names = $students->mapWithKeys(function (Student $student) {
            return [$student->studentID => trim(($student->first_name ?? '').' '.($student->last_name ?? ''))];
        });

        $rows = collect();
        if ($students->isNotEmpty() && Schema::hasTable('student_permissions')) {
            $query = DB::table('student_permissions')
                ->where('schoolID', $schoolID)
                ->where('requester_type', 'parent')
                ->where('requester_id', $parentID)
                ->whereIn('student_id', $students->pluck('studentID'));

            $filterType = $request->input('filter_type', 'all');
            if ($filterType === 'range') {
                if ($request->filled('date_from')) {
                    $query->whereDate('start_date', '>=', $request->input('date_from'));
                }
                if ($request->filled('date_to')) {
                    $query->whereDate('start_date', '<=', $request->input('date_to'));
                }
            } elseif ($filterType === 'month' && $request->filled('filter_month')) {
                $query->whereMonth('start_date', $request->input('filter_month'))
                    ->whereYear('start_date', $request->input('filter_month_year', date('Y')));
            } elseif ($filterType === 'year' && $request->filled('filter_year')) {
                $query->whereYear('start_date', $request->input('filter_year'));
            }

            if ($request->filled('status') && in_array($request->input('status'), ['pending', 'approved', 'rejected'], true)) {
                $query->where('status', $request->input('status'));
            }

            $rows = $query->orderByDesc('created_at')->get()->map(function ($row) use ($names) {
                return [
                    'id' => (int) $row->id,
                    'student_id' => (int) $row->student_id,
                    'student_name' => $names[$row->student_id] ?? '',
                    'start_date' => $row->start_date,
                    'end_date' => $row->end_date,
                    'days_count' => isset($row->days_count) ? (int) $row->days_count : null,
                    'reason_type' => $row->reason_type,
                    'reason_description' => $row->reason_description,
                    'status' => $row->status,
                    'attachment_url' => !empty($row->attachment) ? url('uploads/permissions/'.$row->attachment) : null,
                    'is_read_by_parent' => (bool) ($row->is_read_by_parent ?? true),
                    'created_at' => $row->created_at,
                ];
            });
        }

        $unread = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
        if (Schema::hasColumn('student_permissions', 'is_read_by_parent') && $students->isNotEmpty()) {
            foreach (array_keys($unread) as $status) {
                $unread[$status] = DB::table('student_permissions')
                    ->where('schoolID', $schoolID)
                    ->where('requester_type', 'parent')
                    ->where('requester_id', $parentID)
                    ->whereIn('student_id', $students->pluck('studentID'))
                    ->where('status', $status)
                    ->where('is_read_by_parent', false)
                    ->count();
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'students' => $students->map(fn (Student $student) => $this->studentPayload($student))->values(),
                'pending' => $rows->where('status', 'pending')->values(),
                'approved' => $rows->where('status', 'approved')->values(),
                'rejected' => $rows->where('status', 'rejected')->values(),
                'unread' => $unread,
            ],
        ]);
    }

    public function storePermission(Request $request)
    {
        return app(ParentsContoller::class)->storeParentPermission($request);
    }

    public function markPermissionsRead(Request $request)
    {
        return app(ParentsContoller::class)->markParentPermissionTabRead($request);
    }

    private function monthOverview(Request $request, string $mode)
    {
        [$year, $month] = $this->monthYear($request);
        $search = strtolower(trim((string) $request->input('q', '')));
        $schoolID = (int) $request->attributes->get('mobile_school_id');
        $portal = app(ParentFingerprintPortalService::class);
        $parents = app(ParentsContoller::class);

        $children = [];
        foreach ($this->children($request) as $student) {
            if ($search !== '') {
                $haystack = strtolower(trim(
                    ($student->first_name ?? '').' '.
                    ($student->middle_name ?? '').' '.
                    ($student->last_name ?? '').' '.
                    ($student->admission_number ?? '')
                ));
                if (!str_contains($haystack, $search)) {
                    continue;
                }
            }

            $enabled = $mode !== 'fingerprint' || $portal->isStudentEnabled($student);
            $stats = null;
            if ($enabled) {
                $calendar = $mode === 'fingerprint'
                    ? $parents->mobileFingerprintCalendar($student->studentID, $schoolID, $year, $month)
                    : $parents->mobileAttendanceCalendar($student->studentID, $schoolID, $year, $month);
                $stats = $calendar['stats'] ?? null;
            }

            $card = $this->studentPayload($student);
            $card['fingerprint_enabled'] = $mode === 'fingerprint' ? $enabled : null;
            $card['stats'] = $stats;
            $children[] = $card;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'mode' => $mode,
                'month' => $month,
                'year' => $year,
                'children' => $children,
            ],
        ]);
    }

    private function monthCalendar(Request $request, int $studentID, string $mode)
    {
        $student = $this->ownedChild($request, $studentID);
        [$year, $month] = $this->monthYear($request);
        $schoolID = (int) $request->attributes->get('mobile_school_id');

        if ($mode === 'fingerprint' && !app(ParentFingerprintPortalService::class)->isStudentEnabled($student)) {
            return response()->json([
                'success' => false,
                'message' => 'Fingerprint attendance is not enabled for this student\'s class.',
            ], 403);
        }

        $parents = app(ParentsContoller::class);
        $calendar = $mode === 'fingerprint'
            ? $parents->mobileFingerprintCalendar($student->studentID, $schoolID, $year, $month)
            : $parents->mobileAttendanceCalendar($student->studentID, $schoolID, $year, $month);

        $days = [];
        foreach ($calendar['rows'] ?? [] as $row) {
            foreach ($row as $cell) {
                $days[] = $cell;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'mode' => $mode,
                'month' => $month,
                'year' => $year,
                'month_label' => Carbon::create($year, $month, 1)->locale(app()->getLocale())->isoFormat('MMMM Y'),
                'student' => $this->studentPayload($student),
                'stats' => $calendar['stats'] ?? [],
                'days' => $days,
                'legend' => $calendar['legend'] ?? [],
            ],
        ]);
    }

    private function children(Request $request)
    {
        return Student::with(['subclass.class'])
            ->where('parentID', (int) $request->attributes->get('mobile_parent_id'))
            ->where('schoolID', (int) $request->attributes->get('mobile_school_id'))
            ->where('status', '!=', 'Transferred')
            ->orderBy('first_name')
            ->get();
    }

    private function ownedChild(Request $request, int $studentID, bool $activeOnly = false): Student
    {
        $query = Student::with(['subclass.class'])
            ->where('studentID', $studentID)
            ->where('parentID', (int) $request->attributes->get('mobile_parent_id'))
            ->where('schoolID', (int) $request->attributes->get('mobile_school_id'))
            ->where('status', '!=', 'Transferred');

        if ($activeOnly) {
            $query->where('status', 'Active');
        }

        $student = $query->first();
        if (!$student) {
            abort(response()->json([
                'success' => false,
                'message' => 'Student not found.',
            ], 404));
        }

        return $student;
    }

    private function monthYear(Request $request): array
    {
        $month = max(1, min(12, (int) $request->input('month', (int) date('m'))));
        $year = (int) $request->input('year', (int) date('Y'));
        if ($year < 2000 || $year > 2100) {
            $year = (int) date('Y');
        }

        return [$year, $month];
    }

    private function learningKind(Request $request): string
    {
        return strtolower((string) $request->input('kind', 'note')) === 'past_paper'
            ? 'past_paper'
            : 'note';
    }

    private function parentPayload(ParentModel $parent): array
    {
        return [
            'parentID' => $parent->parentID,
            'schoolID' => $parent->schoolID,
            'first_name' => $parent->first_name,
            'middle_name' => $parent->middle_name,
            'last_name' => $parent->last_name,
            'full_name' => trim(($parent->first_name ?? '').' '.($parent->middle_name ? $parent->middle_name.' ' : '').($parent->last_name ?? '')),
            'phone' => $parent->phone,
            'email' => $parent->email,
            'gender' => $parent->gender,
            'occupation' => $parent->occupation,
            'address' => $parent->address,
            'photo' => $parent->photo ? url('userImages/'.$parent->photo) : null,
        ];
    }

    private function schoolPayload(?School $school): ?array
    {
        if (!$school) {
            return null;
        }

        return [
            'schoolID' => $school->schoolID,
            'school_name' => $school->school_name,
            'school_type' => $school->school_type,
            'registration_number' => $school->registration_number ?? null,
            'logo' => School::publicAssetUrl($school->school_logo ?? null),
        ];
    }

    private function studentPayload(Student $student): array
    {
        $className = $student->subclass && $student->subclass->class
            ? $student->subclass->class->class_name
            : null;
        $subclassName = $student->subclass?->subclass_name;
        $yearService = app(\App\Services\SelectedAcademicYearService::class);
        $isALevel = $yearService->isALevelClassName($className);

        return [
            'studentID' => $student->studentID,
            'first_name' => $student->first_name,
            'middle_name' => $student->middle_name,
            'last_name' => $student->last_name,
            'full_name' => trim(($student->first_name ?? '').' '.($student->middle_name ? $student->middle_name.' ' : '').($student->last_name ?? '')),
            'admission_number' => $student->admission_number,
            'gender' => $student->gender,
            'status' => $student->status,
            'photo' => $student->photo ? url('userImages/'.$student->photo) : null,
            'class' => $className,
            'subclass' => $subclassName,
            'class_label' => trim(($className ?? '').' '.($subclassName ?? '')) ?: null,
            'is_a_level' => $isALevel,
            'level_label' => $isALevel ? 'A Level' : 'O Level',
        ];
    }

    /** Teacher-style service cards matching the parent website menu. */
    private function serviceCards(): array
    {
        return [
            ['key' => 'dashboard', 'section' => 'academics', 'title' => 'Dashboard', 'subtitle' => 'Home summary', 'icon' => 'home', 'path' => '/dashboard'],
            ['key' => 'results', 'section' => 'academics', 'title' => 'Exam results', 'subtitle' => 'Published exam marks', 'icon' => 'trophy', 'path' => '/results'],
            ['key' => 'reports', 'section' => 'academics', 'title' => 'Student report', 'subtitle' => 'Term report', 'icon' => 'book', 'path' => '/results?type=report'],
            ['key' => 'attendance', 'section' => 'academics', 'title' => 'System attendance', 'subtitle' => 'Class attendance', 'icon' => 'calendar', 'path' => '/attendance/overview'],
            ['key' => 'fingerprint', 'section' => 'academics', 'title' => 'Fingerprints', 'subtitle' => 'Fingerprint attendance', 'icon' => 'fingerprint', 'path' => '/fingerprint-attendance'],
            ['key' => 'subjects', 'section' => 'academics', 'title' => 'Subjects', 'subtitle' => 'Elect optional subjects', 'icon' => 'book-open', 'path' => '/children'],
            ['key' => 'home_packages', 'section' => 'academics', 'title' => 'Home package', 'subtitle' => 'Holiday packages', 'icon' => 'package', 'path' => '/home-packages'],
            ['key' => 'notes', 'section' => 'academics', 'title' => 'Notes', 'subtitle' => 'Subject notes', 'icon' => 'note', 'path' => '/learning?kind=note'],
            ['key' => 'past_papers', 'section' => 'academics', 'title' => 'Past papers', 'subtitle' => 'Exam papers', 'icon' => 'file', 'path' => '/learning?kind=past_paper'],
            ['key' => 'payments', 'section' => 'finance', 'title' => 'Make payment', 'subtitle' => 'Control numbers & payments', 'icon' => 'credit-card', 'path' => '/payments'],
            ['key' => 'fees', 'section' => 'finance', 'title' => 'Fees summary', 'subtitle' => 'Balances per child', 'icon' => 'wallet', 'path' => '/fees-summary'],
            ['key' => 'permissions', 'section' => 'account', 'title' => 'Permissions', 'subtitle' => 'Leave / permission requests', 'icon' => 'shield', 'path' => '/permissions'],
            ['key' => 'alerts', 'section' => 'account', 'title' => 'Alerts', 'subtitle' => 'All notifications', 'icon' => 'bell', 'path' => '/notifications'],
        ];
    }

    /**
     * Group subject-level recent_results into tappable exam cards with deep-link query.
     */
    private function shapeResultCards(array $recentResults): array
    {
        return collect($recentResults)
            ->groupBy(function ($row) {
                $examID = $row['examination']['examID'] ?? 0;
                $studentID = $row['student']['studentID'] ?? 0;

                return $examID . ':' . $studentID;
            })
            ->map(function ($rows) {
                $first = $rows->first();
                $examID = (int) ($first['examination']['examID'] ?? 0);
                $studentID = (int) ($first['student']['studentID'] ?? 0);
                $examName = $first['examination']['exam_name'] ?? 'Exam';
                $studentName = trim(($first['student']['first_name'] ?? '') . ' ' . ($first['student']['last_name'] ?? ''));
                $exam = $examID > 0 ? \App\Models\Examination::find($examID) : null;
                $term = $exam->term ?? null;
                $year = $exam->year ?? null;
                $academicYearID = $exam->academic_yearID ?? null;

                // Normalize website term tokens
                $termKey = null;
                if (is_string($term) && $term !== '') {
                    $t = strtolower($term);
                    $termKey = match (true) {
                        str_contains($t, '1') || str_contains($t, 'first') => 'first_term',
                        str_contains($t, '2') || str_contains($t, 'second') => 'second_term',
                        str_contains($t, '3') || str_contains($t, 'third') => 'third_term',
                        default => $t,
                    };
                }

                $open = array_filter([
                    'student' => $studentID ?: null,
                    'exam' => $examID ?: null,
                    'type' => 'exam',
                    'term' => $termKey,
                    'year' => $year,
                    'academic_yearID' => $academicYearID,
                ], fn ($v) => $v !== null && $v !== '');

                return [
                    'title' => $examName,
                    'subtitle' => $studentName,
                    'studentID' => $studentID,
                    'student_name' => $studentName,
                    'examID' => $examID,
                    'exam_name' => $examName,
                    'term' => $termKey,
                    'year' => $year,
                    'academic_yearID' => $academicYearID,
                    'subject_count' => $rows->count(),
                    'date' => $first['date'] ?? null,
                    'screen' => 'results',
                    'open' => $open,
                    'open_path' => '/results?' . http_build_query($open),
                ];
            })
            ->values()
            ->all();
    }

    private function alertOpenParams(array $n): ?array
    {
        $screen = $n['screen'] ?? null;
        if ($screen === 'results' || ($n['type'] ?? '') === 'exam') {
            return ['screen' => 'results', 'type' => 'exam'];
        }
        if ($screen === 'reports' || ($n['type'] ?? '') === 'report') {
            return ['screen' => 'results', 'type' => 'report'];
        }
        if (in_array($screen, ['home_packages', 'notes', 'past_papers'], true)) {
            return ['screen' => $screen];
        }

        return $screen ? ['screen' => $screen] : null;
    }
}
