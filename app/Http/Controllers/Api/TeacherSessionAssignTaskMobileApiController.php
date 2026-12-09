<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassSessionTimetable;
use App\Models\Event;
use App\Models\Holiday;
use App\Models\SessionTask;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

/**
 * Teacher → My Sessions → Assign Task (web /teacher/my-sessions modal)
 *
 *   GET  /api/v1/teacher/sessions/tasks/form
 *   POST /api/v1/teacher/sessions/tasks
 *   POST /api/v1/teacher/sessions/tasks/{taskID}   (rejected only)
 */
class TeacherSessionAssignTaskMobileApiController extends Controller
{
    /**
     * Prefill Assign Task modal (date/time locked; topic/subtopic/description editable).
     * Query: session_timetableID, task_date (Y-m-d)
     */
    public function form(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $sessionTimetableID = (int) $request->query('session_timetableID', 0);
        $taskDate = (string) $request->query('task_date', '');

        if (!$sessionTimetableID || !$taskDate) {
            return response()->json([
                'success' => false,
                'error' => 'session_timetableID and task_date are required',
                'error_code' => 'validation_failed',
            ], 422);
        }

        try {
            $date = Carbon::parse($taskDate)->startOfDay();
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid task_date',
                'error_code' => 'validation_failed',
            ], 422);
        }

        $session = $this->loadOwnedSession($sessionTimetableID, $teacherID);
        if (!$session) {
            return response()->json([
                'success' => false,
                'error' => 'Session not found',
                'error_code' => 'session_not_found',
            ], 404);
        }

        $dayName = $date->format('l');
        if (strcasecmp((string) $session->day, $dayName) !== 0) {
            return response()->json([
                'success' => false,
                'error' => 'task_date does not match this session day ('.$session->day.')',
                'error_code' => 'date_day_mismatch',
            ], 422);
        }

        $blocked = $this->blockedDayReason($schoolID, $date);
        $existing = SessionTask::where('session_timetableID', $sessionTimetableID)
            ->whereDate('task_date', $date->format('Y-m-d'))
            ->first();

        $start = $this->normalizeTime($session->start_time);
        $end = $this->normalizeTime($session->end_time);
        $context = $this->sessionContext($session, $date->format('Y-m-d'), $start, $end);

        return response()->json([
            'success' => true,
            'title' => 'Assign Task',
            'web_path' => '/teacher/my-sessions',
            'can_assign' => $blocked === null && !$existing,
            'block_reason' => $blocked,
            'existing_task' => $existing ? $this->formatTask($existing) : null,
            'session' => $context,
            'form' => [
                'fields' => [
                    [
                        'name' => 'session_timetableID',
                        'type' => 'hidden',
                        'required' => true,
                        'value' => $sessionTimetableID,
                    ],
                    [
                        'name' => 'task_date',
                        'type' => 'hidden',
                        'required' => true,
                        'value' => $date->format('Y-m-d'),
                        'display' => $date->format('l, j F Y'),
                        'readonly' => true,
                        'label' => 'Date',
                    ],
                    [
                        'name' => 'time_display',
                        'type' => 'display',
                        'value' => $context['time_range'],
                        'readonly' => true,
                        'label' => 'Time',
                    ],
                    [
                        'name' => 'topic',
                        'type' => 'text',
                        'required' => true,
                        'max' => 255,
                        'label' => 'Topic',
                        'placeholder' => 'Enter topic',
                    ],
                    [
                        'name' => 'subtopic',
                        'type' => 'text',
                        'required' => false,
                        'max' => 255,
                        'label' => 'Subtopic',
                        'placeholder' => 'Enter subtopic (optional)',
                    ],
                    [
                        'name' => 'task_description',
                        'type' => 'textarea',
                        'required' => true,
                        'min' => 10,
                        'label' => 'Description',
                        'placeholder' => 'Describe the task (min 10 characters)',
                        'hint' => 'Minimum 10 characters',
                    ],
                ],
                'submit' => 'POST /sessions/tasks',
            ],
            'message' => $existing
                ? 'A task is already assigned for this session on this date'
                : ($blocked ? $blocked : 'Assign Task form ready'),
        ]);
    }

    /**
     * Submit Assign Task (same fields as website modal).
     */
    public function store(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'session_timetableID' => 'required|integer|exists:class_session_timetables,session_timetableID',
            'task_date' => 'required|date',
            'topic' => 'required|string|max:255',
            'subtopic' => 'nullable|string|max:255',
            'task_description' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'error_code' => 'validation_failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $sessionTimetableID = (int) $request->input('session_timetableID');
        $taskDate = Carbon::parse($request->input('task_date'))->format('Y-m-d');

        $session = $this->loadOwnedSession($sessionTimetableID, $teacherID);
        if (!$session) {
            return response()->json([
                'success' => false,
                'error' => 'Session not found',
                'error_code' => 'session_not_found',
            ], 404);
        }

        $date = Carbon::parse($taskDate)->startOfDay();
        if (strcasecmp((string) $session->day, $date->format('l')) !== 0) {
            return response()->json([
                'success' => false,
                'error' => 'task_date does not match this session day ('.$session->day.')',
                'error_code' => 'date_day_mismatch',
            ], 422);
        }

        $blocked = $this->blockedDayReason($schoolID, $date);
        if ($blocked) {
            return response()->json([
                'success' => false,
                'error' => $blocked,
                'error_code' => 'day_blocked',
            ], 422);
        }

        $existing = SessionTask::where('session_timetableID', $sessionTimetableID)
            ->whereDate('task_date', $taskDate)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'error' => 'Task already assigned for this session on this date',
                'error_code' => 'task_exists',
                'existing_task' => $this->formatTask($existing),
            ], 422);
        }

        $task = SessionTask::create([
            'schoolID' => $schoolID,
            'session_timetableID' => $sessionTimetableID,
            'teacherID' => $teacherID,
            'task_date' => $taskDate,
            'topic' => $request->input('topic'),
            'subtopic' => $request->input('subtopic'),
            'task_description' => $request->input('task_description'),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task assigned successfully',
            'task' => $this->formatTask($task),
            'session' => $this->sessionContext(
                $session,
                $taskDate,
                $this->normalizeTime($session->start_time),
                $this->normalizeTime($session->end_time)
            ),
        ]);
    }

    /**
     * Resubmit a rejected task (Tasks screen / same fields).
     */
    public function update(Request $request, ?int $taskID = null, ?int $session_taskID = null): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $id = (int) ($taskID ?: $session_taskID ?: $request->route('taskID') ?: $request->route('session_taskID') ?: 0);

        $validator = Validator::make($request->all(), [
            'topic' => 'required|string|max:255',
            'subtopic' => 'nullable|string|max:255',
            'task_description' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'error_code' => 'validation_failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $task = SessionTask::where('session_taskID', $id)
            ->where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$task) {
            return response()->json([
                'success' => false,
                'error' => 'Task not found',
                'error_code' => 'task_not_found',
            ], 404);
        }

        if (strtolower((string) $task->status) !== 'rejected') {
            return response()->json([
                'success' => false,
                'error' => 'Only rejected tasks can be updated',
                'error_code' => 'not_editable',
                'task' => $this->formatTask($task),
            ], 422);
        }

        $task->update([
            'topic' => $request->input('topic'),
            'subtopic' => $request->input('subtopic'),
            'task_description' => $request->input('task_description'),
            'status' => 'pending',
            'admin_comment' => null,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task updated and resubmitted successfully',
            'task' => $this->formatTask($task->fresh()),
        ]);
    }

    private function loadOwnedSession(int $sessionTimetableID, int $teacherID): ?ClassSessionTimetable
    {
        return ClassSessionTimetable::with(['subclass.class', 'subject', 'classSubject.subject'])
            ->where('session_timetableID', $sessionTimetableID)
            ->where('teacherID', $teacherID)
            ->first();
    }

    /** @return array<string,mixed> */
    private function sessionContext(ClassSessionTimetable $session, string $date, string $start, string $end): array
    {
        $subjectName = $session->classSubject->subject->subject_name
            ?? $session->subject->subject_name
            ?? 'N/A';
        if ($session->is_prepo) {
            $subjectName .= ' (Prepo)';
        }

        $className = $session->subclass?->class?->class_name ?? '';
        $subclassName = $session->subclass?->subclass_name ?? '';
        $classLabel = trim($className.($className && $subclassName ? ' - ' : '').$subclassName);

        return [
            'session_timetableID' => (int) $session->session_timetableID,
            'day' => $session->day,
            'date' => $date,
            'start_time' => $start,
            'end_time' => $end,
            'start_time_formatted' => Carbon::parse($start)->format('g:i A'),
            'end_time_formatted' => Carbon::parse($end)->format('g:i A'),
            'time_range' => Carbon::parse($start)->format('g:i A').' - '.Carbon::parse($end)->format('g:i A'),
            'subject_name' => $subjectName,
            'class_name' => $className ?: null,
            'subclass_name' => $subclassName ?: null,
            'class_label' => $classLabel !== '' ? $classLabel : null,
            'is_prepo' => (bool) ($session->is_prepo ?? false),
        ];
    }

    /** @return array<string,mixed> */
    private function formatTask(SessionTask $task): array
    {
        return [
            'session_taskID' => (int) $task->session_taskID,
            'session_timetableID' => (int) $task->session_timetableID,
            'task_date' => $task->task_date
                ? Carbon::parse($task->task_date)->format('Y-m-d')
                : null,
            'topic' => $task->topic,
            'subtopic' => $task->subtopic,
            'task_description' => $task->task_description,
            'status' => $task->status,
            'status_label' => ucfirst((string) $task->status),
            'admin_comment' => $task->admin_comment,
            'can_edit' => strtolower((string) $task->status) === 'rejected',
            'created_at' => $task->created_at
                ? Carbon::parse($task->created_at)->format('Y-m-d H:i:s')
                : null,
        ];
    }

    private function blockedDayReason(int $schoolID, Carbon $date): ?string
    {
        if ($date->isWeekend()) {
            return 'Cannot assign task on weekend';
        }

        $dateStr = $date->format('Y-m-d');
        $holiday = Holiday::where('schoolID', $schoolID)
            ->whereDate('start_date', '<=', $dateStr)
            ->whereDate('end_date', '>=', $dateStr)
            ->exists();
        if ($holiday) {
            return 'Cannot assign task on a holiday';
        }

        $event = Event::where('schoolID', $schoolID)
            ->whereDate('event_date', $dateStr)
            ->where('is_non_working_day', true)
            ->exists();
        if ($event) {
            return 'Cannot assign task on a non-working day';
        }

        return null;
    }

    private function normalizeTime($time): string
    {
        if ($time instanceof \DateTimeInterface) {
            return $time->format('H:i:s');
        }
        $str = (string) $time;
        if (strlen($str) === 5) {
            $str .= ':00';
        }

        return $str !== '' ? $str : '00:00:00';
    }

    /** @return array{0:?int,1:?int,2:?JsonResponse} */
    private function auth(): array
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');
        $userType = Session::get('user_type');

        if ($userType !== 'Teacher' || !$teacherID || !$schoolID) {
            return [null, null, response()->json(['success' => false, 'error' => 'Unauthorized'], 401)];
        }

        return [$teacherID, $schoolID, null];
    }
}
