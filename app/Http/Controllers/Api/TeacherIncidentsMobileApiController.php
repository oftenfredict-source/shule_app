<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TeachersController;
use App\Models\TeacherFeedback;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Teacher → Incidents (web /teacher/incidents)
 * Shared page also covers Suggestions (/teacher/suggestions).
 *
 * Mobile:
 *   GET  /api/v1/teacher/incidents/hub
 *   GET  /api/v1/teacher/incidents
 *   GET  /api/v1/teacher/incidents/{feedbackID}
 *   POST /api/v1/teacher/incidents
 *   GET  /api/v1/teacher/suggestions/hub   (same shape, type=suggestion)
 *   GET  /api/v1/teacher/suggestions
 *   POST /api/v1/teacher/suggestions
 *   POST /api/v1/teacher/feedback          (compat: type=suggestion|incident)
 */
class TeacherIncidentsMobileApiController extends Controller
{
    /**
     * GET /incidents/hub  or  /suggestions/hub
     */
    public function hub(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $type = $this->resolveType($request);
        $items = $this->queryFeedback($teacherID, $schoolID, $type, $request)->get();
        $stats = $this->stats($items);
        $this->markRead($teacherID, $schoolID, $type);

        $base = $type === 'incident' ? '/incidents' : '/suggestions';
        $title = $type === 'incident' ? 'Incidents' : 'Suggestions';

        return response()->json([
            'success' => true,
            'title' => $title,
            'web_path' => $type === 'incident' ? '/teacher/incidents' : '/teacher/suggestions',
            'type' => $type,
            'tabs' => [
                'suggestions' => [
                    'key' => 'suggestions',
                    'label' => 'Suggestions',
                    'endpoint' => 'GET /suggestions/hub',
                    'active' => $type === 'suggestion',
                ],
                'incidents' => [
                    'key' => 'incidents',
                    'label' => 'Incidents',
                    'endpoint' => 'GET /incidents/hub',
                    'active' => $type === 'incident',
                ],
            ],
            'sections' => [
                'send' => [
                    'key' => 'send',
                    'label' => 'Send',
                    'endpoint' => 'POST '.$base,
                    'body' => ['type' => $type, 'message' => 'required string'],
                ],
                'view' => [
                    'key' => 'view',
                    'label' => 'View',
                    'endpoint' => 'GET '.$base.'?section=view',
                    'count' => $stats['total'],
                ],
                'report' => [
                    'key' => 'report',
                    'label' => 'Report',
                    'endpoint' => 'GET '.$base.'?section=report',
                    'stats' => $stats,
                ],
            ],
            'stats' => $stats,
            'filters' => [
                'date_from' => $request->query('date_from'),
                'date_to' => $request->query('date_to'),
                'status' => $request->query('status'),
            ],
            'preview' => $items->take(5)->map(fn ($row) => $this->formatRow($row))->values(),
            'endpoints' => [
                'list' => 'GET '.$base,
                'detail' => 'GET '.$base.'/{feedbackID}',
                'send' => 'POST '.$base,
                'send_compat' => 'POST /feedback',
            ],
            'note' => 'Messages go to Admin for review. Status updates (pending / approved / rejected) appear here with optional admin_response.',
            'message' => $title.' hub ready',
        ]);
    }

    /**
     * GET /incidents  or  /suggestions
     */
    public function index(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $type = $this->resolveType($request);
        $items = $this->queryFeedback($teacherID, $schoolID, $type, $request)->get();
        $stats = $this->stats($items);
        $this->markRead($teacherID, $schoolID, $type);

        $status = $request->query('status');
        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $items = $items->where('status', $status)->values();
        }

        return response()->json([
            'success' => true,
            'title' => $type === 'incident' ? 'Incidents' : 'Suggestions',
            'type' => $type,
            'section' => $request->query('section', 'view'),
            'stats' => $stats,
            'filters' => [
                'date_from' => $request->query('date_from'),
                'date_to' => $request->query('date_to'),
                'status' => $status,
            ],
            'counts' => [
                'total_returned' => $items->count(),
            ],
            'items' => $items->map(fn ($row) => $this->formatRow($row))->values(),
            'message' => $items->isEmpty()
                ? 'No '.$type.' records for the selected filters'
                : ucfirst($type).' list ready',
        ]);
    }

    /**
     * GET /incidents/{feedbackID}  or  /suggestions/{feedbackID}
     */
    public function detail(Request $request, int $feedbackID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $row = TeacherFeedback::where('feedbackID', $feedbackID)
            ->where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$row) {
            return response()->json([
                'success' => false,
                'error' => 'Feedback not found',
                'error_code' => 'feedback_not_found',
            ], 404);
        }

        if (!(bool) $row->is_read_by_teacher) {
            $row->is_read_by_teacher = true;
            $row->save();
        }

        return response()->json([
            'success' => true,
            'title' => $row->type === 'incident' ? 'Incident Details' : 'Suggestion Details',
            'item' => $this->formatRow($row, true),
            'message' => 'Details ready',
        ]);
    }

    /**
     * POST /incidents  or  /suggestions  or  /feedback
     * Body: { type?: suggestion|incident, message: "..." }
     */
    public function store(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        // Infer type from route/path when omitted
        if (!$request->filled('type')) {
            $request->merge(['type' => $this->resolveType($request)]);
        }

        $request->headers->set('Accept', 'application/json');
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        try {
            $result = app()->call(
                [app(TeachersController::class), 'storeTeacherFeedback'],
                ['request' => $request]
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'error_code' => 'validation_failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if ($result instanceof JsonResponse) {
            $payload = $result->getData(true) ?: [];
            if ($payload['success'] ?? false) {
                $type = (string) $request->input('type', 'incident');
                $latest = TeacherFeedback::where('teacherID', $teacherID)
                    ->where('schoolID', $schoolID)
                    ->where('type', $type)
                    ->orderByDesc('feedbackID')
                    ->first();
                $payload['item'] = $latest ? $this->formatRow($latest, true) : null;
                $payload['type'] = $type;
            } else {
                $payload['error'] = $payload['message'] ?? $payload['error'] ?? 'Send failed';
            }

            return response()->json($payload, $result->getStatusCode());
        }

        return response()->json([
            'success' => false,
            'error' => 'Unexpected feedback response',
        ], 500);
    }

    private function resolveType(Request $request): string
    {
        $routeType = (string) ($request->route('feedback_type')
            ?? ($request->route()->defaults['feedback_type'] ?? ''));
        if (in_array($routeType, ['suggestion', 'incident'], true)) {
            return $routeType;
        }

        $tab = (string) $request->query('tab', '');
        if ($tab === 'suggestions') {
            return 'suggestion';
        }
        if ($tab === 'incidents') {
            return 'incident';
        }

        $path = trim($request->path(), '/');
        if (str_contains($path, 'suggestions')) {
            return 'suggestion';
        }

        return 'incident';
    }

    /** @return \Illuminate\Database\Eloquent\Builder<\App\Models\TeacherFeedback> */
    private function queryFeedback(int $teacherID, int $schoolID, string $type, Request $request)
    {
        $query = TeacherFeedback::where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->where('type', $type)
            ->orderByDesc('created_at');

        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, TeacherFeedback>|\Illuminate\Database\Eloquent\Collection<int, TeacherFeedback>  $items
     * @return array{total:int,pending:int,approved:int,rejected:int}
     */
    private function stats($items): array
    {
        return [
            'total' => $items->count(),
            'pending' => $items->where('status', 'pending')->count(),
            'approved' => $items->where('status', 'approved')->count(),
            'rejected' => $items->where('status', 'rejected')->count(),
        ];
    }

    private function markRead(int $teacherID, int $schoolID, string $type): void
    {
        TeacherFeedback::where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->where('type', $type)
            ->where('is_read_by_teacher', false)
            ->update(['is_read_by_teacher' => true]);
    }

    /** @return array<string,mixed> */
    private function formatRow(TeacherFeedback $row, bool $full = false): array
    {
        $created = $row->created_at ? Carbon::parse($row->created_at) : null;
        $responded = $row->responded_at ? Carbon::parse($row->responded_at) : null;
        $due = $row->response_due_date ? Carbon::parse($row->response_due_date) : null;

        $data = [
            'feedbackID' => (int) $row->feedbackID,
            'type' => $row->type,
            'message' => $row->message,
            'status' => $row->status,
            'status_label' => ucfirst((string) $row->status),
            'admin_response' => $row->admin_response,
            'has_admin_response' => !empty($row->admin_response),
            'response_due_date' => $due ? $due->format('Y-m-d') : null,
            'responded_at' => $responded ? $responded->format('Y-m-d H:i:s') : null,
            'is_read_by_admin' => (bool) $row->is_read_by_admin,
            'is_read_by_teacher' => (bool) $row->is_read_by_teacher,
            'created_at' => $created ? $created->format('Y-m-d H:i:s') : null,
            'created_date' => $created ? $created->format('Y-m-d') : null,
            'actions' => [
                'detail' => 'GET /'.($row->type === 'incident' ? 'incidents' : 'suggestions').'/'.(int) $row->feedbackID,
            ],
        ];

        if ($full) {
            $data['schoolID'] = (int) $row->schoolID;
            $data['teacherID'] = (int) $row->teacherID;
            $data['updated_at'] = $row->updated_at
                ? Carbon::parse($row->updated_at)->format('Y-m-d H:i:s')
                : null;
        }

        return $data;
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
