<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SmsUsageLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SuperAdminSmsConfigController extends Controller
{
    private function ensureSuperAdmin()
    {
        if (Session::get('user_type') !== 'SuperAdmin') {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $month = $request->query('month');
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        $year = substr($month, 0, 4);

        $schools = School::orderBy('school_name', 'asc')
            ->get([
                'schoolID',
                'school_name',
                'registration_number',
                'environment',
                'status',
                'senderID',
                'sms_enabled',
                'sms_yearly_quota',
            ]);

        $monthUsage = SmsUsageLog::monthlyTotalsBySchool($month);
        $yearUsage = SmsUsageLog::yearlyTotalsBySchool($year);

        $rows = $schools->map(function (School $school) use ($monthUsage, $yearUsage, $year) {
            $m = $monthUsage[$school->schoolID] ?? null;
            $y = $yearUsage[$school->schoolID] ?? null;
            $sentMonth = (int) ($m['sent_count'] ?? 0);
            $failedMonth = (int) ($m['failed_count'] ?? 0);
            $sentYear = (int) ($y['sent_count'] ?? 0);
            $failedYear = (int) ($y['failed_count'] ?? 0);
            $quota = $school->sms_yearly_quota;
            $remaining = $quota === null ? null : max(0, (int) $quota - $sentYear);
            $pct = ($quota !== null && (int) $quota > 0)
                ? min(100, round(($sentYear / (int) $quota) * 100, 1))
                : null;

            return [
                'schoolID' => $school->schoolID,
                'school_name' => $school->school_name,
                'registration_number' => $school->registration_number,
                'environment' => $school->environment ?: 'Demo',
                'status' => $school->status,
                'senderID' => $school->senderID,
                'sms_enabled' => (bool) $school->sms_enabled,
                'sms_yearly_quota' => $quota,
                'sent_month' => $sentMonth,
                'failed_month' => $failedMonth,
                'sent_year' => $sentYear,
                'failed_year' => $failedYear,
                'remaining' => $remaining,
                'usage_pct' => $pct,
                'year' => $year,
            ];
        });

        $totals = [
            'schools' => $rows->count(),
            'sms_on' => $rows->where('sms_enabled', true)->count(),
            'with_quota' => $rows->whereNotNull('sms_yearly_quota')->count(),
            'sent_month' => $rows->sum('sent_month'),
            'sent_year' => $rows->sum('sent_year'),
            'near_limit' => $rows->filter(fn ($r) => $r['usage_pct'] !== null && $r['usage_pct'] >= 80)->count(),
        ];

        $monthOptions = [];
        for ($i = 0; $i < 12; $i++) {
            $d = now()->startOfMonth()->subMonths($i);
            $monthOptions[] = [
                'value' => $d->format('Y-m'),
                'label' => $d->format('F Y'),
            ];
        }

        return view('SuperAdmin.sms_config', [
            'rows' => $rows,
            'totals' => $totals,
            'month' => $month,
            'year' => $year,
            'monthLabel' => Carbon::createFromFormat('Y-m-d', $month . '-01')->format('F Y'),
            'monthOptions' => $monthOptions,
        ]);
    }

    public function show($schoolID)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $school = School::find($schoolID);
        if (!$school) {
            return response()->json(['success' => false, 'message' => 'School not found'], 404);
        }

        $month = request('month');
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        return response()->json([
            'success' => true,
            'school' => [
                'schoolID' => $school->schoolID,
                'school_name' => $school->school_name,
                'senderID' => $school->senderID,
                'sms_enabled' => (bool) $school->sms_enabled,
                'sms_yearly_quota' => $school->sms_yearly_quota,
                'sent_this_month' => $school->smsUsedInMonth($month),
                'sent_this_year' => $school->smsUsedInYear($month),
                'remaining' => $school->smsRemainingInYear($month),
            ],
        ]);
    }

    public function save(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $quotaInput = $request->input('sms_yearly_quota', $request->input('sms_monthly_quota'));

        $validator = Validator::make(array_merge($request->all(), [
            'sms_yearly_quota' => $quotaInput,
        ]), [
            'schoolID' => 'required|integer|exists:schools,schoolID',
            'senderID' => 'nullable|string|max:11|regex:/^[A-Za-z0-9]*$/',
            'sms_enabled' => 'nullable|boolean',
            'sms_yearly_quota' => 'nullable|integer|min:0|max:5000000',
            'unlimited' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $school = School::find($request->input('schoolID'));
        if (!$school) {
            return response()->json(['success' => false, 'message' => 'School not found'], 404);
        }

        $school->senderID = $request->filled('senderID') ? trim((string) $request->input('senderID')) : null;
        $school->sms_enabled = $request->boolean('sms_enabled', true);

        if ($request->boolean('unlimited') || $quotaInput === '' || $quotaInput === null) {
            $school->sms_yearly_quota = null;
        } else {
            $school->sms_yearly_quota = (int) $quotaInput;
        }

        $school->save();

        $month = now()->format('Y-m');

        return response()->json([
            'success' => true,
            'message' => 'SMS settings saved.',
            'school' => [
                'schoolID' => $school->schoolID,
                'senderID' => $school->senderID,
                'sms_enabled' => (bool) $school->sms_enabled,
                'sms_yearly_quota' => $school->sms_yearly_quota,
                'sent_this_month' => $school->smsUsedInMonth($month),
                'sent_this_year' => $school->smsUsedInYear($month),
                'remaining' => $school->smsRemainingInYear($month),
            ],
        ]);
    }

    public function usageHistory($schoolID)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $school = School::find($schoolID);
        if (!$school) {
            return response()->json(['success' => false, 'message' => 'School not found'], 404);
        }

        $year = (int) (request('year') ?: now()->year);
        $quota = $school->sms_yearly_quota;
        $sentYear = SmsUsageLog::countSentForSchoolYear((int) $schoolID, (string) $year);
        $remaining = $quota === null ? null : max(0, (int) $quota - $sentYear);

        $history = [];
        for ($m = 1; $m <= 12; $m++) {
            $d = Carbon::create($year, $m, 1);
            $ym = $d->format('Y-m');
            $sent = SmsUsageLog::countSentForSchoolMonth((int) $schoolID, $ym);
            [$start, $end] = SmsUsageLog::monthBounds($ym);
            $failed = SmsUsageLog::query()
                ->where('schoolID', $schoolID)
                ->where('status', 'failed')
                ->whereBetween('created_at', [$start, $end])
                ->count();

            $history[] = [
                'month' => $ym,
                'label' => $d->format('M Y'),
                'sent' => $sent,
                'failed' => $failed,
            ];
        }

        return response()->json([
            'success' => true,
            'school_name' => $school->school_name,
            'year' => $year,
            'quota' => $quota,
            'sent_year' => $sentYear,
            'remaining' => $remaining,
            'history' => $history,
        ]);
    }
}
