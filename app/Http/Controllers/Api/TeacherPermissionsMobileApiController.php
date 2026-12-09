<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermissionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

/**
 * Teacher HR Permissions — clean JSON for mobile.
 *
 * Web: /teacher/permissions (tabs request / pending / approved / rejected)
 *
 * GET  /api/v1/teacher/permissions/hub
 * GET  /api/v1/teacher/permissions/pending
 * GET  /api/v1/teacher/permissions/approved
 * GET  /api/v1/teacher/permissions/rejected
 * GET  /api/v1/teacher/permissions/list?status=pending|approved|rejected
 */
class TeacherPermissionsMobileApiController extends Controller
{
    /** GET /permissions/hub — tab counts + unread badges */
    public function hub(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $base = PermissionRequest::query()
            ->where('schoolID', $schoolID)
            ->where('requester_type', 'teacher')
            ->where('teacherID', $teacherID);

        $pending = (clone $base)->where('status', 'pending')->count();
        $approved = (clone $base)->where('status', 'approved')->count();
        $rejected = (clone $base)->where('status', 'rejected')->count();

        return response()->json([
            'success' => true,
            'tabs' => [
                'request' => ['key' => 'request', 'label' => 'Request'],
                'pending' => [
                    'key' => 'pending',
                    'label' => 'Pending',
                    'count' => $pending,
                    'unread' => (clone $base)->where('status', 'pending')->where('is_read_by_requester', false)->count(),
                    'endpoint' => 'GET /permissions/pending',
                ],
                'approved' => [
                    'key' => 'approved',
                    'label' => 'Completed',
                    'count' => $approved,
                    'unread' => (clone $base)->where('status', 'approved')->where('is_read_by_requester', false)->count(),
                    'endpoint' => 'GET /permissions/approved',
                ],
                'rejected' => [
                    'key' => 'rejected',
                    'label' => 'Rejected',
                    'count' => $rejected,
                    'unread' => (clone $base)->where('status', 'rejected')->where('is_read_by_requester', false)->count(),
                    'endpoint' => 'GET /permissions/rejected',
                ],
            ],
            'next_steps' => [
                'create' => 'POST /permissions (multipart, attachment required)',
                'pending' => 'GET /permissions/pending',
                'approved' => 'GET /permissions/approved',
                'rejected' => 'GET /permissions/rejected',
            ],
            'message' => 'Permissions hub ready',
        ]);
    }

    /** GET /permissions/pending */
    public function pending(Request $request): JsonResponse
    {
        return $this->listByStatus($request, 'pending');
    }

    /** GET /permissions/approved  (web tab: Completed) */
    public function approved(Request $request): JsonResponse
    {
        return $this->listByStatus($request, 'approved');
    }

    /** GET /permissions/rejected */
    public function rejected(Request $request): JsonResponse
    {
        return $this->listByStatus($request, 'rejected');
    }

    /** GET /permissions/list?status=pending|approved|rejected */
    public function list(Request $request): JsonResponse
    {
        $status = strtolower((string) $request->input('status', 'pending'));
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return response()->json([
                'success' => false,
                'error' => 'status must be pending, approved, or rejected',
                'error_code' => 'invalid_status',
            ], 422);
        }

        return $this->listByStatus($request, $status);
    }

    private function listByStatus(Request $request, string $status): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $query = PermissionRequest::query()
            ->where('schoolID', $schoolID)
            ->where('requester_type', 'teacher')
            ->where('teacherID', $teacherID)
            ->where('status', $status);

        $this->applyFilters($query, $request);

        $rows = $query->orderByDesc('created_at')->orderByDesc('permissionID')->get();

        // Mark as read (same as website when opening the tab)
        PermissionRequest::query()
            ->where('schoolID', $schoolID)
            ->where('requester_type', 'teacher')
            ->where('teacherID', $teacherID)
            ->where('status', $status)
            ->where('is_read_by_requester', false)
            ->update(['is_read_by_requester' => true]);

        $items = $rows->map(fn (PermissionRequest $p) => $this->serialize($p))->values();

        return response()->json([
            'success' => true,
            'status' => $status,
            'tab' => $status === 'approved' ? 'completed' : $status,
            'count' => $items->count(),
            'permissions' => $items,
            'items' => $items, // alias for clients that expect items[]
            'filters' => [
                'filter_type' => $request->input('filter_type', 'all'),
                'date_from' => $request->input('date_from'),
                'date_to' => $request->input('date_to'),
                'filter_month' => $request->input('filter_month'),
                'filter_month_year' => $request->input('filter_month_year'),
                'filter_year' => $request->input('filter_year'),
            ],
            'message' => $items->isEmpty()
                ? 'No '.$status.' permission requests'
                : $items->count().' '.$status.' request(s)',
        ]);
    }

    private function applyFilters($query, Request $request): void
    {
        $filterType = $request->input('filter_type', 'all');

        // Prefer start_date for days-mode; fall back to created_at so hours-mode still appears
        $dateExpr = 'COALESCE(start_date, DATE(created_at))';

        if ($filterType === 'range') {
            $from = $request->input('date_from');
            $to = $request->input('date_to');
            if ($from) {
                $query->whereRaw($dateExpr.' >= ?', [$from]);
            }
            if ($to) {
                $query->whereRaw($dateExpr.' <= ?', [$to]);
            }
        } elseif ($filterType === 'month') {
            $month = $request->input('filter_month');
            $year = $request->input('filter_month_year', date('Y'));
            if ($month) {
                $query->whereRaw('MONTH('.$dateExpr.') = ?', [(int) $month])
                    ->whereRaw('YEAR('.$dateExpr.') = ?', [(int) $year]);
            }
        } elseif ($filterType === 'year') {
            $year = $request->input('filter_year', date('Y'));
            if ($year) {
                $query->whereRaw('YEAR('.$dateExpr.') = ?', [(int) $year]);
            }
        }
    }

    private function serialize(PermissionRequest $p): array
    {
        $attachmentPath = $p->attachment_path;
        $hasAttachment = !empty($attachmentPath);
        $attachmentUrl = null;
        if ($hasAttachment) {
            if (Storage::disk('public')->exists($attachmentPath)) {
                $attachmentUrl = asset('storage/'.$attachmentPath);
            } elseif (str_contains((string) $attachmentPath, '/')) {
                $attachmentUrl = asset($attachmentPath);
            } else {
                $attachmentUrl = asset('uploads/permissions/'.$attachmentPath);
            }
        }

        $startDate = $p->start_date ? $p->start_date->format('Y-m-d') : null;
        $endDate = $p->end_date ? $p->end_date->format('Y-m-d') : null;
        $startTime = $p->start_time ? substr((string) $p->start_time, 0, 5) : null;
        $endTime = $p->end_time ? substr((string) $p->end_time, 0, 5) : null;

        $period = null;
        if ($p->time_mode === 'days') {
            $period = trim(($startDate ?? '').' → '.($endDate ?? ''));
            if ($p->days_count) {
                $period .= ' ('.$p->days_count.' days)';
            }
        } elseif ($p->time_mode === 'hours') {
            $period = trim(($startTime ?? '').' – '.($endTime ?? ''));
        }

        return [
            'permissionID' => (int) $p->permissionID,
            'status' => $p->status,
            'time_mode' => $p->time_mode,
            'days_count' => $p->days_count !== null ? (int) $p->days_count : null,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'period_label' => $period,
            'reason_type' => $p->reason_type,
            'reason_description' => $p->reason_description,
            'admin_response' => $p->admin_response,
            'has_attachment' => $hasAttachment,
            'attachment_path' => $attachmentPath,
            'attachment_url' => $attachmentUrl,
            'attachment_endpoint' => 'GET /permissions/'.$p->permissionID.'/attachment',
            'pdf_endpoint' => 'GET /permissions/'.$p->permissionID.'/pdf',
            'progress_endpoint' => 'GET /permissions/progress?permissionID='.$p->permissionID,
            'current_approval_order' => (int) ($p->current_approval_order ?? 0),
            'is_chain_completed' => (bool) ($p->is_chain_completed ?? false),
            'created_at' => optional($p->created_at)->toDateTimeString(),
            'reviewed_at' => optional($p->reviewed_at)->toDateTimeString(),
            'can_edit_resubmit' => $p->status === 'rejected',
        ];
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
