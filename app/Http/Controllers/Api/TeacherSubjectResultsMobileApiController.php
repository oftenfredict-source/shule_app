<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TeachersController;
use App\Models\ClassSubject;
use App\Models\Result;
use App\Models\TeacherResultPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Add / Edit Results from My Subjects (web /teacherSubjects → Add Result / Edit Result).
 *
 * Bulk catalog Add Results (year → exam → class) remains GET /add-results
 * (docs/TEACHER_EXAM_API.md). This hub is subject-first like the subject card.
 *
 * GET  /api/v1/teacher/subject-results/subjects
 * GET  /api/v1/teacher/subject-results/hub?class_subjectID=
 * GET  /api/v1/teacher/subject-results/edit/subjects
 * GET  /api/v1/teacher/subject-results/edit/hub?class_subjectID=
 * GET  /api/v1/teacher/subject-results/edit/marks?class_subjectID=&examID=
 * GET  /api/v1/teacher/subject-results/view/subjects
 * GET  /api/v1/teacher/subject-results/view/hub?class_subjectID=
 * GET  /api/v1/teacher/subject-results/view/marks?class_subjectID=&examID=
 * POST /api/v1/teacher/subject-results/save  → TeachersController::saveSubjectResults
 */
class TeacherSubjectResultsMobileApiController extends Controller
{
    /** GET /subject-results/subjects */
    public function subjects(Request $request): JsonResponse
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');
        if (!$teacherID || !$schoolID) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        $perm = TeacherResultPermission::where('schoolID', $schoolID)->first();
        $canAddResults = $perm ? (bool) $perm->result_button_status : true;

        $classSubjects = ClassSubject::with([
            'subject.components',
            'class',
            'subclass.class',
            'componentTeachers',
        ])
            ->where('status', 'Active')
            ->where(function ($q) use ($teacherID) {
                $q->where('teacherID', $teacherID)
                    ->orWhereHas('componentTeachers', function ($cq) use ($teacherID) {
                        $cq->where('teacherID', $teacherID);
                    });
            })
            ->whereHas('subject', fn ($q) => $q->where('status', 'Active'))
            ->orderBy('class_subjectID')
            ->get()
            ->filter(fn ($cs) => $cs->subject !== null)
            ->values();

        $subjects = $classSubjects->map(function (ClassSubject $cs) use ($teacherID) {
            if ($cs->subclass && $cs->subclass->class) {
                $classLabel = $cs->subclass->class->class_name.' - '.$cs->subclass->subclass_name;
            } elseif ($cs->class) {
                $classLabel = $cs->class->class_name.' - All subclasses';
            } else {
                $classLabel = 'N/A';
            }

            $isDuo = (bool) ($cs->subject->is_duo ?? false)
                && $cs->subject->components->count() > 0;

            $myComponents = [];
            if ($isDuo) {
                $byComp = $cs->componentTeachers->keyBy('componentID');
                foreach ($cs->subject->components->sortBy('sort_order') as $comp) {
                    $assign = $byComp->get($comp->componentID);
                    if ($assign && (int) $assign->teacherID === $teacherID) {
                        $myComponents[] = [
                            'componentID' => (int) $comp->componentID,
                            'component_name' => $comp->component_name,
                            'max_marks' => (int) $comp->max_marks,
                        ];
                    }
                }
            }

            return [
                'class_subjectID' => (int) $cs->class_subjectID,
                'subjectID' => (int) $cs->subjectID,
                'subject_name' => $cs->subject->subject_name ?? 'N/A',
                'subject_code' => $cs->subject->subject_code ?? '',
                'class_label' => $classLabel,
                'classID' => $cs->classID
                    ? (int) $cs->classID
                    : (optional($cs->subclass)->classID ? (int) $cs->subclass->classID : null),
                'subclassID' => $cs->subclassID ? (int) $cs->subclassID : null,
                'is_duo_subject' => $isDuo,
                'my_papers' => $myComponents,
                'can_add_results' => true, // per-subject ownership already filtered; school gate below
            ];
        })->values();

        return response()->json([
            'success' => true,
            'can_add_results' => $canAddResults,
            'result_button_status' => $canAddResults,
            'subjects' => $subjects,
            'message' => !$canAddResults
                ? 'Result entry is disabled for this school'
                : ($subjects->isEmpty()
                    ? 'No teaching subjects assigned'
                    : 'Select a subject to add results'),
        ]);
    }

    /**
     * GET /subject-results/hub?class_subjectID=
     * One call: duo papers + examinations open for entry (same prep as web Add Results modal).
     */
    public function hub(Request $request, $classSubjectID = null): JsonResponse
    {
        $id = (int) ($classSubjectID
            ?: $request->input('class_subjectID')
            ?: $request->route('classSubjectID')
            ?: 0);

        if ($id <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $schoolID = (int) Session::get('schoolID');
        $perm = TeacherResultPermission::where('schoolID', $schoolID)->first();
        $canAddResults = $perm ? (bool) $perm->result_button_status : true;

        $papersRaw = app()->call(
            [app(TeachersController::class), 'getClassSubjectPapers'],
            ['classSubjectID' => $id]
        );
        if ($papersRaw instanceof JsonResponse && $papersRaw->getStatusCode() >= 400) {
            return $papersRaw;
        }
        $papers = $papersRaw instanceof JsonResponse ? $papersRaw->getData(true) : [];

        // Entry form: only exams with enter_result (do not pass for_view)
        $examsRequest = Request::create(
            '/api/v1/teacher/subjects/'.$id.'/examinations',
            'GET',
            array_merge($request->all(), [
                'teacherID' => Session::get('teacherID'),
                'schoolID' => Session::get('schoolID'),
                'user_id' => Session::get('userID'),
                'user_type' => 'Teacher',
            ])
        );
        $examsRequest->headers->replace($request->headers->all());
        $examsRaw = app()->call(
            [app(TeachersController::class), 'getExaminationsForSubjectAPI'],
            ['request' => $examsRequest, 'classSubjectID' => $id]
        );
        $examsPayload = $examsRaw instanceof JsonResponse ? $examsRaw->getData(true) : [];
        if ($examsRaw instanceof JsonResponse && $examsRaw->getStatusCode() >= 400) {
            return $examsRaw;
        }

        $isDuo = (bool) ($papers['is_duo'] ?? false);
        $myPapers = $papers['my_papers'] ?? [];

        return response()->json([
            'success' => true,
            'can_add_results' => $canAddResults,
            'class_subjectID' => $id,
            'subject_name' => $papers['subject_name']
                ?? ($examsPayload['data']['class_subject']['subject_name'] ?? null),
            'is_duo' => $isDuo,
            'my_papers' => $myPapers,
            'all_papers' => $papers['all_papers'] ?? [],
            'examinations' => $examsPayload['data']['examinations'] ?? [],
            'next_steps' => [
                'if_duo' => 'Pick componentID from my_papers before loading students/results',
                'students' => 'GET /subject-students?class_subjectID='.$id,
                'existing_marks' => 'GET /subjects/'.$id.'/results/{examID}',
                'exam_attendance' => 'GET /subjects/'.$id.'/exam-attendance?examID=&subjectID=',
                'save' => 'POST /subject-results/save',
            ],
            'message' => $canAddResults
                ? 'Subject results hub ready'
                : 'Result entry is disabled for this school',
        ]);
    }

    /**
     * GET /subject-results/edit/subjects
     * Same picker as Add Result (web Edit Result uses the same subject list).
     */
    public function editSubjects(Request $request): JsonResponse
    {
        $response = $this->subjects($request);
        $payload = $response->getData(true);
        if (($payload['success'] ?? false) === true) {
            $payload['mode'] = 'edit';
            $payload['message'] = !($payload['can_add_results'] ?? true)
                ? 'Result entry is disabled for this school'
                : (empty($payload['subjects'])
                    ? 'No teaching subjects assigned'
                    : 'Select a subject to edit results');
            return response()->json($payload, $response->getStatusCode());
        }

        return $response;
    }

    /**
     * GET /subject-results/edit/hub?class_subjectID=
     * Same prep as Add Result hub, plus has_results / results_count per exam
     * so the Edit screen can prefer exams that already have marks.
     */
    public function editHub(Request $request, $classSubjectID = null): JsonResponse
    {
        $id = (int) ($classSubjectID
            ?: $request->input('class_subjectID')
            ?: $request->route('classSubjectID')
            ?: 0);

        if ($id <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $hubRaw = $this->hub($request, $id);
        $hub = $hubRaw->getData(true);
        if ($hubRaw->getStatusCode() >= 400) {
            return $hubRaw;
        }

        $exams = $hub['examinations'] ?? [];
        $examIds = [];
        foreach ($exams as $exam) {
            $eid = (int) ($exam['exam_id'] ?? $exam['examID'] ?? 0);
            if ($eid > 0) {
                $examIds[] = $eid;
            }
        }

        $counts = [];
        if ($examIds !== []) {
            $counts = Result::query()
                ->where('class_subjectID', $id)
                ->whereIn('examID', $examIds)
                ->whereNotNull('marks')
                ->selectRaw('examID, COUNT(*) as results_count')
                ->groupBy('examID')
                ->pluck('results_count', 'examID')
                ->all();
        }

        $enriched = [];
        foreach ($exams as $exam) {
            $eid = (int) ($exam['exam_id'] ?? $exam['examID'] ?? 0);
            $count = (int) ($counts[$eid] ?? 0);
            $exam['exam_id'] = $eid;
            $exam['has_results'] = $count > 0;
            $exam['results_count'] = $count;
            $exam['editable'] = (bool) ($exam['enter_result'] ?? false)
                && !((bool) ($exam['is_term_closed'] ?? false));
            $enriched[] = $exam;
        }

        // Prefer exams that already have marks (Edit Result UX)
        usort($enriched, function ($a, $b) {
            $ha = (int) ($a['has_results'] ?? false);
            $hb = (int) ($b['has_results'] ?? false);
            if ($ha !== $hb) {
                return $hb <=> $ha;
            }

            return ((int) ($b['exam_id'] ?? 0)) <=> ((int) ($a['exam_id'] ?? 0));
        });

        return response()->json([
            'success' => true,
            'mode' => 'edit',
            'can_add_results' => (bool) ($hub['can_add_results'] ?? true),
            'class_subjectID' => $id,
            'subject_name' => $hub['subject_name'] ?? null,
            'is_duo' => (bool) ($hub['is_duo'] ?? false),
            'my_papers' => $hub['my_papers'] ?? [],
            'all_papers' => $hub['all_papers'] ?? [],
            'examinations' => $enriched,
            'next_steps' => [
                'if_duo' => 'Pick componentID from my_papers before loading students/marks',
                'students' => 'GET /subject-students?class_subjectID='.$id,
                'existing_marks' => 'GET /subject-results/edit/marks?class_subjectID='.$id.'&examID={examID}',
                'existing_marks_alias' => 'GET /subjects/'.$id.'/results/{examID}',
                'exam_attendance' => 'GET /subjects/'.$id.'/exam-attendance?examID=&subjectID=',
                'excel_template' => 'GET /subjects/'.$id.'/results/{examID}/template',
                'excel_parse' => 'POST /results/parse-excel',
                'excel_upload' => 'POST /results/upload-excel',
                'save' => 'POST /subject-results/save',
            ],
            'message' => ($hub['can_add_results'] ?? true)
                ? 'Subject edit-results hub ready — load existing marks after picking an exam'
                : 'Result entry is disabled for this school',
        ]);
    }

    /**
     * GET /subject-results/edit/marks?class_subjectID=&examID=
     * Alias-friendly load of existing marks for the Edit Result form.
     */
    public function editMarks(Request $request): JsonResponse
    {
        $classSubjectID = (int) ($request->input('class_subjectID')
            ?: $request->route('classSubjectID')
            ?: 0);
        $examID = (int) ($request->input('examID')
            ?: $request->input('exam_id')
            ?: $request->route('examID')
            ?: 0);
        $componentID = $request->input('componentID') ?: $request->input('component_id');
        $testWeek = $request->input('test_week');

        if ($classSubjectID <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }
        if ($examID <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select an examination first (examID is required).',
                'error_code' => 'exam_required',
            ], 422);
        }

        $teacherID = Session::get('teacherID');
        $schoolID = Session::get('schoolID');
        $userID = Session::get('userID');

        $params = array_filter([
            'teacherID' => $teacherID,
            'schoolID' => $schoolID,
            'user_id' => $userID,
            'user_type' => 'Teacher',
            'componentID' => $componentID,
            'test_week' => $testWeek,
        ], static fn ($v) => $v !== null && $v !== '');

        $resultsRequest = Request::create(
            '/api/v1/teacher/subjects/'.$classSubjectID.'/results/'.$examID,
            'GET',
            $params
        );
        $resultsRequest->headers->replace($request->headers->all());
        foreach ($params as $key => $value) {
            $resultsRequest->headers->set($key, (string) $value);
        }

        $raw = app()->call(
            [app(TeachersController::class), 'getSubjectResultsAPI'],
            [
                'request' => $resultsRequest,
                'classSubjectID' => $classSubjectID,
                'examID' => $examID,
            ]
        );

        if (!$raw instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load existing marks',
            ], 500);
        }

        $payload = $raw->getData(true);
        if ($raw->getStatusCode() >= 400) {
            return $raw;
        }

        $rows = $payload['data']['results'] ?? [];
        $marks = [];
        foreach ($rows as $row) {
            $sid = (int) ($row['student_id'] ?? $row['studentID'] ?? 0);
            if ($sid <= 0) {
                continue;
            }
            $marks[] = [
                'studentID' => $sid,
                'student_id' => $sid,
                'student_name' => $row['student_name'] ?? null,
                'admission_number' => $row['admission_number'] ?? null,
                'marks' => $row['marks'] ?? null,
                'grade' => $row['grade'] ?? null,
                'remark' => $row['remark'] ?? null,
                'result_id' => $row['result_id'] ?? null,
                'exam_id' => (int) ($row['exam_id'] ?? $examID),
            ];
        }

        return response()->json([
            'success' => true,
            'mode' => 'edit',
            'class_subjectID' => $classSubjectID,
            'examID' => $examID,
            'componentID' => $componentID ? (int) $componentID : null,
            'test_week' => $testWeek,
            'results' => $marks,
            'total_results' => count($marks),
            'class_subject' => $payload['data']['class_subject'] ?? null,
            'next_steps' => [
                'students' => 'GET /subject-students?class_subjectID='.$classSubjectID,
                'save' => 'POST /subject-results/save',
            ],
            'message' => count($marks) > 0
                ? 'Existing marks loaded — edit then save'
                : 'No marks saved yet for this exam — form starts empty (same as Add Result)',
        ]);
    }

    /**
     * GET /subject-results/view/subjects
     * View Results picker — always available (not gated by result_button_status).
     */
    public function viewSubjects(Request $request): JsonResponse
    {
        $response = $this->subjects($request);
        $payload = $response->getData(true);
        if (($payload['success'] ?? false) !== true) {
            return $response;
        }

        $payload['mode'] = 'view';
        $payload['can_view_results'] = true;
        $payload['message'] = empty($payload['subjects'])
            ? 'No teaching subjects assigned'
            : 'Select a subject to view results';

        // View is not blocked when Add/Edit is disabled
        unset($payload['message_blocked']);

        return response()->json($payload, $response->getStatusCode());
    }

    /**
     * GET /subject-results/view/hub?class_subjectID=
     * Same prep as website View Results: examinations with for_view=1
     * (includes closed-entry exams that already have saved marks).
     */
    public function viewHub(Request $request, $classSubjectID = null): JsonResponse
    {
        $id = (int) ($classSubjectID
            ?: $request->input('class_subjectID')
            ?: $request->route('classSubjectID')
            ?: 0);

        if ($id <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $teacherID = Session::get('teacherID');
        $schoolID = Session::get('schoolID');
        if (!$teacherID || !$schoolID) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        $papersRaw = app()->call(
            [app(TeachersController::class), 'getClassSubjectPapers'],
            ['classSubjectID' => $id]
        );
        if ($papersRaw instanceof JsonResponse && $papersRaw->getStatusCode() >= 400) {
            return $papersRaw;
        }
        $papers = $papersRaw instanceof JsonResponse ? $papersRaw->getData(true) : [];

        $examsRequest = Request::create(
            '/get_examinations_for_subject/'.$id,
            'GET',
            array_merge($request->all(), [
                'for_view' => 1,
                'teacherID' => $teacherID,
                'schoolID' => $schoolID,
            ])
        );
        $examsRequest->headers->replace($request->headers->all());
        $examsRaw = app()->call(
            [app(TeachersController::class), 'getExaminationsForSubject'],
            ['request' => $examsRequest, 'classSubjectID' => $id]
        );
        if ($examsRaw instanceof JsonResponse && $examsRaw->getStatusCode() >= 400) {
            return $examsRaw;
        }
        $examsPayload = $examsRaw instanceof JsonResponse ? $examsRaw->getData(true) : [];
        $exams = $examsPayload['examinations'] ?? [];

        $examIds = [];
        foreach ($exams as $exam) {
            $eid = (int) ($exam['exam_id'] ?? $exam['examID'] ?? 0);
            if ($eid > 0) {
                $examIds[] = $eid;
            }
        }

        $counts = [];
        if ($examIds !== []) {
            $counts = Result::query()
                ->where('class_subjectID', $id)
                ->whereIn('examID', $examIds)
                ->whereNotNull('marks')
                ->selectRaw('examID, COUNT(*) as results_count')
                ->groupBy('examID')
                ->pluck('results_count', 'examID')
                ->all();
        }

        $terms = [];
        $enriched = [];
        foreach ($exams as $exam) {
            $eid = (int) ($exam['exam_id'] ?? $exam['examID'] ?? 0);
            $count = (int) ($counts[$eid] ?? 0);
            $term = $exam['term'] ?? null;
            if ($term && !in_array($term, $terms, true)) {
                $terms[] = $term;
            }
            $enriched[] = array_merge(is_array($exam) ? $exam : (array) $exam, [
                'exam_id' => $eid,
                'examID' => $eid,
                'has_results' => $count > 0,
                'results_count' => $count,
                'enter_result' => (bool) ($exam['enter_result'] ?? false),
                'read_only' => true,
            ]);
        }

        // Prefer exams that already have marks
        usort($enriched, function ($a, $b) {
            $ha = (int) ($a['has_results'] ?? false);
            $hb = (int) ($b['has_results'] ?? false);
            if ($ha !== $hb) {
                return $hb <=> $ha;
            }

            return ((int) ($b['exam_id'] ?? 0)) <=> ((int) ($a['exam_id'] ?? 0));
        });

        $isDuo = (bool) ($papers['is_duo'] ?? false);

        return response()->json([
            'success' => true,
            'mode' => 'view',
            'can_view_results' => true,
            'class_subjectID' => $id,
            'subject_name' => $papers['subject_name']
                ?? ($examsPayload['class_name'] ?? null),
            'class_name' => $examsPayload['class_name'] ?? null,
            'is_a_level' => (bool) ($examsPayload['is_a_level'] ?? false),
            'header_academic_yearID' => $examsPayload['header_academic_yearID'] ?? null,
            'header_academic_year_ids' => $examsPayload['header_academic_year_ids'] ?? [],
            'header_academic_year_label' => $examsPayload['header_academic_year_label'] ?? null,
            'terms' => $terms,
            'is_duo' => $isDuo,
            'my_papers' => $papers['my_papers'] ?? [],
            'all_papers' => $papers['all_papers'] ?? [],
            'examinations' => $enriched,
            'next_steps' => [
                'filter_term' => 'Client filter examinations[].term (first_term / second_term)',
                'marks' => 'GET /subject-results/view/marks?class_subjectID='.$id.'&examID={examID}',
                'marks_alias' => 'GET /subjects/'.$id.'/results/{examID}',
                'pdf' => 'GET /subjects/'.$id.'/results/{examID}/pdf',
                'pdf_optional_week' => 'GET /subjects/'.$id.'/results/{examID}/pdf?test_week=',
            ],
            'message' => empty($enriched)
                ? 'No examinations found for this subject'
                : 'Subject view-results hub ready — pick an exam to load marks (read-only)',
        ]);
    }

    /**
     * GET /subject-results/view/marks?class_subjectID=&examID=
     * Read-only marks table for View Results (same source as website get_subject_results).
     */
    public function viewMarks(Request $request): JsonResponse
    {
        $classSubjectID = (int) ($request->input('class_subjectID')
            ?: $request->route('classSubjectID')
            ?: 0);
        $examID = (int) ($request->input('examID')
            ?: $request->input('exam_id')
            ?: $request->route('examID')
            ?: 0);
        $componentID = $request->input('componentID') ?: $request->input('component_id');
        $testWeek = $request->input('test_week');

        if ($classSubjectID <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }
        if ($examID <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select an examination first (examID is required).',
                'error_code' => 'exam_required',
            ], 422);
        }

        $params = array_filter([
            'componentID' => $componentID,
            'test_week' => $testWeek,
            'all_subclasses' => $request->input('all_subclasses'),
        ], static fn ($v) => $v !== null && $v !== '');

        $resultsRequest = Request::create(
            '/get_subject_results/'.$classSubjectID.'/'.$examID,
            'GET',
            $params
        );
        $resultsRequest->headers->replace($request->headers->all());

        $raw = app()->call(
            [app(TeachersController::class), 'getSubjectResults'],
            [
                'request' => $resultsRequest,
                'classSubjectID' => $classSubjectID,
                'examID' => $examID,
            ]
        );

        if (!$raw instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load results',
            ], 500);
        }
        if ($raw->getStatusCode() >= 400) {
            return $raw;
        }

        $payload = $raw->getData(true);
        $rows = $payload['results'] ?? [];
        $results = [];
        foreach ($rows as $row) {
            $row = is_array($row) ? $row : (array) $row;
            $student = $row['student'] ?? null;
            if (is_object($student)) {
                $student = (array) $student;
            }
            $sid = (int) ($row['studentID'] ?? $student['studentID'] ?? 0);
            $first = $student['first_name'] ?? '';
            $middle = $student['middle_name'] ?? '';
            $last = $student['last_name'] ?? '';
            $name = trim(preg_replace('/\s+/', ' ', $first.' '.$middle.' '.$last));

            $results[] = [
                'studentID' => $sid,
                'student_id' => $sid,
                'student_name' => $name !== '' ? $name : ($row['student_name'] ?? null),
                'admission_number' => $student['admission_number'] ?? ($row['admission_number'] ?? null),
                'examination_number' => $row['examination_number']
                    ?? ($student['examination_number'] ?? null),
                'gender' => $student['gender'] ?? ($row['gender'] ?? null),
                'marks' => $row['marks'] ?? null,
                'exam_marks' => $row['exam_marks'] ?? ($row['marks'] ?? null),
                'ca_marks' => $row['ca_marks'] ?? null,
                'total_marks' => $row['total_marks'] ?? ($row['marks'] ?? null),
                'avg_marks' => $row['avg_marks'] ?? null,
                'grade' => $row['grade'] ?? null,
                'remark' => $row['remark'] ?? null,
                'paper_marks' => $row['paper_marks'] ?? null,
                'result_id' => $row['resultID'] ?? ($row['result_id'] ?? null),
            ];
        }

        return response()->json([
            'success' => true,
            'mode' => 'view',
            'read_only' => true,
            'class_subjectID' => $classSubjectID,
            'examID' => $examID,
            'componentID' => $componentID ? (int) $componentID : null,
            'test_week' => $testWeek,
            'class_name' => $payload['class_name'] ?? null,
            'is_a_level' => (bool) ($payload['is_a_level'] ?? false),
            'has_ca' => (bool) ($payload['has_ca'] ?? false),
            'is_duo' => (bool) ($payload['is_duo'] ?? false),
            'duo_papers' => $payload['duo_papers'] ?? [],
            'paper_max_total' => $payload['paper_max_total'] ?? null,
            'available_test_weeks' => $payload['available_test_weeks'] ?? [],
            'attendance' => $payload['attendance'] ?? [],
            'attendance_has_records' => (bool) ($payload['attendance_has_records'] ?? false),
            'results' => $results,
            'total_results' => count($results),
            'next_steps' => [
                'pdf' => 'GET /subjects/'.$classSubjectID.'/results/'.$examID.'/pdf'
                    .($testWeek ? '?test_week='.rawurlencode((string) $testWeek) : ''),
            ],
            'message' => count($results) > 0
                ? 'Results loaded (read-only)'
                : 'No results found for this examination',
        ]);
    }
}
