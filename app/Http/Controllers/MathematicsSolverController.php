<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Student;
use App\Models\StudentPortalMathAttempt;
use App\Services\MathematicsSolverService;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MathematicsSolverController extends Controller
{
    public function __construct(private MathematicsSolverService $solver)
    {
    }

    public function solve(Request $request)
    {
        [$student, $school] = $this->requireStudent();

        $validator = Validator::make($request->all(), [
            'question' => 'nullable|string|max:1000',
            'question_latex' => 'nullable|string|max:2000',
            'topic' => 'nullable|string|in:' . implode(',', MathematicsSolverService::TOPICS),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'status' => 'invalid',
                'message' => $validator->errors()->first() ?: 'Invalid question.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $question = trim((string) $request->input('question', ''));
        $latex = $request->filled('question_latex') ? trim((string) $request->input('question_latex')) : null;
        $topic = $request->input('topic');

        if ($question === '' && ($latex === null || $latex === '')) {
            return response()->json([
                'success' => false,
                'status' => 'invalid',
                'message' => 'Enter a question or build an equation in the MathLive editor.',
            ], 422);
        }

        // Full Results API accepts presentation LaTeX; prefer MathLive latex when present.
        // Docs: https://products.wolframalpha.com/api/documentation
        $result = $this->solver->solve($question, $topic, $latex);

        $attempt = StudentPortalMathAttempt::create([
            'schoolID' => (int) $school->schoolID,
            'studentID' => (int) $student->studentID,
            'topic' => $topic,
            'question_text' => $question !== '' ? $question : ($latex ?: ''),
            'question_latex' => $latex ?: null,
            'status' => $result['status'],
            'wolfram_success' => $result['wolfram_success'],
            'wolfram_error' => $result['wolfram_error'],
            'result_summary' => $result['result_summary'],
            'steps_text' => $result['steps_text'],
            'pods_json' => [
                'pods' => $result['pods'] ?? [],
                'assumptions' => $result['assumptions'] ?? [],
                'warnings' => $result['warnings'] ?? [],
                'didyoumeans' => $result['didyoumeans'] ?? [],
            ],
            'response_ms' => $result['response_ms'],
        ]);

        return response()->json([
            'success' => $result['ok'],
            'status' => $result['status'],
            'message' => $result['message'],
            'attempt_id' => $attempt->id,
            'result_summary' => $result['result_summary'],
            'steps_text' => $result['steps_text'],
            'pods' => $result['pods'],
            'assumptions' => $result['assumptions'] ?? [],
            'warnings' => $result['warnings'] ?? [],
            'didyoumeans' => $result['didyoumeans'] ?? [],
            'response_ms' => $result['response_ms'],
            'created_at' => optional($attempt->created_at)->toDateTimeString(),
        ], $result['ok'] ? 200 : ($result['status'] === 'invalid' ? 422 : ($result['status'] === 'timeout' ? 504 : 502)));
    }

    public function history(Request $request)
    {
        [$student, $school] = $this->requireStudent();

        $attempts = StudentPortalMathAttempt::where('schoolID', $school->schoolID)
            ->where('studentID', $student->studentID)
            ->latest('id')
            ->limit(20)
            ->get([
                'id',
                'topic',
                'question_text',
                'question_latex',
                'status',
                'result_summary',
                'steps_text',
                'pods_json',
                'response_ms',
                'created_at',
            ]);

        return response()->json([
            'success' => true,
            'attempts' => $attempts,
        ]);
    }

    public function show(int $id)
    {
        [$student, $school] = $this->requireStudent();

        $attempt = StudentPortalMathAttempt::where('schoolID', $school->schoolID)
            ->where('studentID', $student->studentID)
            ->where('id', $id)
            ->first();

        if (!$attempt) {
            return response()->json([
                'success' => false,
                'message' => 'Attempt not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'attempt' => $attempt,
        ]);
    }

    /**
     * @return array{0:Student,1:School}
     */
    private function requireStudent(): array
    {
        $studentID = Session::get('student_portal_studentID');
        $schoolID = Session::get('student_portal_schoolID');
        if (!$studentID || !$schoolID) {
            abort(response()->json([
                'success' => false,
                'message' => 'Please sign in to the student portal first.',
            ], 401));
        }

        $student = Student::where('studentID', $studentID)->where('schoolID', $schoolID)->where('status', 'Active')->first();
        $school = School::find($schoolID);
        if (!$student || !$school || !$school->isStudentPortalEnabled()) {
            Session::forget(['student_portal_studentID', 'student_portal_schoolID']);
            abort(response()->json([
                'success' => false,
                'message' => 'Student portal session expired. Please sign in again.',
            ], 401));
        }

        // Touch enrollment service so class context stays consistent with portal.
        app(StudentEnrollmentService::class)->currentEnrollment((int) $student->studentID, (int) $school->schoolID);

        return [$student, $school];
    }
}
