<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SessionTask;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Teacher → My Tasks (web /teacher/my-tasks)
 * Lists session tasks assigned from My Sessions.
 *
 *   GET  /api/v1/teacher/tasks/hub
 *   GET  /api/v1/teacher/tasks
 *   GET  /api/v1/teacher/tasks/{session_taskID}
 *   GET  /api/v1/teacher/tasks/{session_taskID}/edit
 */
class TeacherMyTasksMobileApiController extends Controller
{
    /**
     * Hub: filters + stats + preview (same screen as website toolbar + table).
     */
    public function hub(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $all = $this->baseQuery($teacherID, $schoolID)->get();
        $filtered = $this->applyFilters($all, $request);
        $stats = $this->stats($all);

        return response()->json([
            'success' => true,
            'title' => 'My Tasks',
            'web_path' => '/teacher/my-tasks',
            'assign_from' => [
                'label' => 'Assign from Sessions',
                'endpoint' => 'GET /sessions?week=0',
                'web_path' => '/teacher/my-sessions',
            ],
            'filters' => [
                'status' => [
                    'options' => [
                        ['value' => '', 'label' => 'All statuses'],
                        ['value' => 'pending', 'label' => 'Pending'],
                        ['value' => 'approved', 'label' => 'Approved'],
                        ['value' => 'rejected', 'label' => 'Rejected'],
                    ],
                    'current' => $request->query('status') ?: null,
                ],
                'date' => [
                    'type' => 'date',
                    'current' => $request->query('date') ?: null,
                ],
                'apply' => 'GET /tasks?status=&date=',
            ],
            'stats' => $stats,
            'counts' => [
                'total' => $all->count(),
                'filtered' => $filtered->count(),
            ],
            'preview' => $filtered->take(10)->map(fn ($t) => $this->formatTask($t))->values(),
            'endpoints' => [
                'list' => 'GET /tasks',
                'detail' => 'GET /tasks/{session_taskID}',
                'edit_form' => 'GET /tasks/{session_taskID}/edit',
                'resubmit' => 'POST /sessions/tasks/{session_taskID}',
            ],
            'message' => $filtered->isEmpty()
                ? 'No tasks for the selected filters'
                : 'My Tasks hub ready',
        ]);
    }

    /**
     * List assigned tasks. Query: status=pending|approved|rejected, date=Y-m-d
     */
    public function index(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $all = $this->baseQuery($teacherID, $schoolID)->get();
        $filtered = $this->applyFilters($all, $request);

        return response()->json([
            'success' => true,
            'title' => 'My Tasks',
            'web_path' => '/teacher/my-tasks',
            'filters' => [
                'status' => $request->query('status') ?: null,
                'date' => $request->query('date') ?: null,
            ],
            'stats' => $this->stats($all),
            'counts' => [
                'total' => $all->count(),
                'returned' => $filtered->count(),
            ],
            'tasks' => $filtered->map(fn ($t) => $this->formatTask($t))->values(),
            'assign_from' => [
                'endpoint' => 'GET /sessions?week=0',
                'web_path' => '/teacher/my-sessions',
            ],
            'message' => $filtered->isEmpty()
                ? 'No tasks found. Assign tasks from My Sessions.'
                : 'Tasks list ready',
        ]);
    }

    /**
     * Task details (description + admin comment + review info).
     */
    public function detail(Request $request, int $session_taskID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $task = $this->findOwned($session_taskID, $teacherID, $schoolID);
        if (!$task) {
            return response()->json([
                'success' => false,
                'error' => 'Task not found',
                'error_code' => 'task_not_found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'title' => 'Task Details',
            'task' => $this->formatTask($task, true),
            'message' => 'Details ready',
        ]);
    }

    /**
     * Edit & resubmit form (rejected only) — same modal as website.
     */
    public function editForm(Request $request, int $session_taskID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $task = $this->findOwned($session_taskID, $teacherID, $schoolID);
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
                'error' => 'Only rejected tasks can be edited',
                'error_code' => 'not_editable',
                'task' => $this->formatTask($task, true),
            ], 422);
        }

        $session = $task->sessionTimetable;
        $start = $this->normalizeTime($session->start_time ?? null);
        $end = $this->normalizeTime($session->end_time ?? null);
        $taskDate = Carbon::parse($task->task_date)->format('Y-m-d');

        return response()->json([
            'success' => true,
            'title' => 'Edit & Resubmit Task',
            'can_edit' => true,
            'task' => $this->formatTask($task, true),
            'form' => [
                'fields' => [
                    [
                        'name' => 'session_taskID',
                        'type' => 'hidden',
                        'value' => (int) $task->session_taskID,
                    ],
                    [
                        'name' => 'task_date',
                        'type' => 'display',
                        'value' => $taskDate,
                        'display' => Carbon::parse($taskDate)->format('l, j F Y'),
                        'readonly' => true,
                        'label' => 'Date',
                    ],
                    [
                        'name' => 'time_display',
                        'type' => 'display',
                        'value' => Carbon::parse($start)->format('g:i A').' - '.Carbon::parse($end)->format('g:i A'),
                        'readonly' => true,
                        'label' => 'Time',
                    ],
                    [
                        'name' => 'topic',
                        'type' => 'text',
                        'required' => true,
                        'max' => 255,
                        'value' => $task->topic,
                        'label' => 'Topic',
                    ],
                    [
                        'name' => 'subtopic',
                        'type' => 'text',
                        'required' => false,
                        'max' => 255,
                        'value' => $task->subtopic,
                        'label' => 'Subtopic',
                    ],
                    [
                        'name' => 'task_description',
                        'type' => 'textarea',
                        'required' => true,
                        'min' => 10,
                        'value' => $task->task_description,
                        'label' => 'Description',
                    ],
                ],
                'submit' => 'POST /sessions/tasks/'.(int) $task->session_taskID,
                'submit_alias' => 'POST /tasks/'.(int) $task->session_taskID.'/resubmit',
            ],
            'message' => 'Edit form ready',
        ]);
    }

    /** @return \Illuminate\Database\Eloquent\Builder<\App\Models\SessionTask> */
    private function baseQuery(int $teacherID, int $schoolID)
    {
        return SessionTask::with([
            'sessionTimetable.subject',
            'sessionTimetable.classSubject.subject',
            'sessionTimetable.subclass.class',
            'approver',
        ])
            ->where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->orderByDesc('task_date')
            ->orderByDesc('created_at');
    }

    /**
     * @param  \Illuminate\Support\Collection<int, SessionTask>  $tasks
     * @return \Illuminate\Support\Collection<int, SessionTask>
     */
    private function applyFilters($tasks, Request $request)
    {
        $status = $request->query('status');
        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $tasks = $tasks->where('status', $status)->values();
        }

        $date = $request->query('date');
        if ($date) {
            $tasks = $tasks->filter(function (SessionTask $task) use ($date) {
                return Carbon::parse($task->task_date)->format('Y-m-d') === $date;
            })->values();
        }

        return $tasks;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, SessionTask>  $tasks
     * @return array{total:int,pending:int,approved:int,rejected:int}
     */
    private function stats($tasks): array
    {
        return [
            'total' => $tasks->count(),
            'pending' => $tasks->where('status', 'pending')->count(),
            'approved' => $tasks->where('status', 'approved')->count(),
            'rejected' => $tasks->where('status', 'rejected')->count(),
        ];
    }

    private function findOwned(int $taskID, int $teacherID, int $schoolID): ?SessionTask
    {
        return SessionTask::with([
            'sessionTimetable.subject',
            'sessionTimetable.classSubject.subject',
            'sessionTimetable.subclass.class',
            'approver',
        ])
            ->where('session_taskID', $taskID)
            ->where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->first();
    }

    /** @return array<string,mixed> */
    private function formatTask(SessionTask $task, bool $full = false): array
    {
        $session = $task->sessionTimetable;
        $subjectName = $session->subject->subject_name
            ?? $session->classSubject->subject->subject_name
            ?? 'N/A';
        if ($session && ($session->is_prepo ?? false)) {
            $subjectName .= ' (Prepo)';
        }

        $className = $session->subclass?->class?->class_name ?? '';
        $subclassName = $session->subclass?->subclass_name ?? '';
        $classLabel = trim($className.($className && $subclassName ? ' - ' : '').$subclassName);

        $start = $this->normalizeTime($session->start_time ?? null);
        $end = $this->normalizeTime($session->end_time ?? null);
        $taskDate = $task->task_date ? Carbon::parse($task->task_date) : null;
        $created = $task->created_at ? Carbon::parse($task->created_at) : null;
        $approvedAt = $task->approved_at ? Carbon::parse($task->approved_at) : null;
        $canEdit = strtolower((string) $task->status) === 'rejected';

        $data = [
            'session_taskID' => (int) $task->session_taskID,
            'session_timetableID' => (int) $task->session_timetableID,
            'task_date' => $taskDate ? $taskDate->format('Y-m-d') : null,
            'task_date_formatted' => $taskDate ? $taskDate->format('d M Y') : null,
            'status' => $task->status,
            'status_label' => ucfirst((string) $task->status),
            'topic' => $task->topic,
            'subtopic' => $task->subtopic,
            'subject_name' => $subjectName,
            'class_name' => $className ?: null,
            'subclass_name' => $subclassName ?: null,
            'class_label' => $classLabel !== '' ? $classLabel : null,
            'session_start' => $start,
            'session_end' => $end,
            'session_start_formatted' => $start ? Carbon::parse($start)->format('g:i A') : null,
            'session_end_formatted' => $end ? Carbon::parse($end)->format('g:i A') : null,
            'time_range' => ($start && $end)
                ? Carbon::parse($start)->format('g:i A').' - '.Carbon::parse($end)->format('g:i A')
                : null,
            'has_admin_comment' => !empty($task->admin_comment),
            'can_edit' => $canEdit,
            'created_at' => $created ? $created->format('Y-m-d H:i:s') : null,
            'created_date' => $created ? $created->format('Y-m-d') : null,
            'actions' => [
                'detail' => 'GET /tasks/'.(int) $task->session_taskID,
                'edit' => $canEdit ? 'GET /tasks/'.(int) $task->session_taskID.'/edit' : null,
                'resubmit' => $canEdit ? 'POST /sessions/tasks/'.(int) $task->session_taskID : null,
            ],
        ];

        if ($full || $canEdit || !empty($task->admin_comment)) {
            $data['task_description'] = $task->task_description;
            $data['admin_comment'] = $task->admin_comment;
        }

        if ($full) {
            $data['approved_by'] = $task->approved_by ? (int) $task->approved_by : null;
            $data['approver_name'] = $task->approver->name ?? null;
            $data['approved_at'] = $approvedAt ? $approvedAt->format('Y-m-d H:i:s') : null;
            $data['reviewed_label'] = ($task->approved_by && $approvedAt)
                ? 'Reviewed by '.($task->approver->name ?? 'Admin').' on '.$approvedAt->format('d M Y g:i A')
                : null;
        }

        return $data;
    }

    private function normalizeTime($time): ?string
    {
        if ($time === null || $time === '') {
            return null;
        }
        if ($time instanceof \DateTimeInterface) {
            return $time->format('H:i:s');
        }
        $str = (string) $time;
        if (strlen($str) === 5) {
            $str .= ':00';
        }

        return $str;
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
