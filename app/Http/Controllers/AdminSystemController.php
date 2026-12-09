<?php

namespace App\Http\Controllers;

use App\Models\LoginFailedAttempt;
use App\Models\OtpPhoneBlock;
use App\Models\OtherStaff;
use App\Models\ParentModel;
use App\Models\School;
use App\Models\SchoolSupportTicket;
use App\Models\SchoolSupportTicketReply;
use App\Models\SystemSetting;
use App\Models\Teacher;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserLog;
use App\Models\Watchman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Collection;

class AdminSystemController extends Controller
{
    private function schoolId(): int
    {
        $id = (int) Session::get('schoolID');
        if (!$id || Session::get('user_type') !== 'Admin') {
            abort(403, 'Admin access required.');
        }

        return $id;
    }

    private function school(): School
    {
        $school = School::find($this->schoolId());
        if (!$school) {
            abort(404, 'School not found.');
        }

        return $school;
    }

    private function prefKey(int $schoolID, string $name): string
    {
        return 'school.' . $schoolID . '.' . $name;
    }

    /**
     * Resolve user IDs belonging to a school.
     * users.schoolID is not always present — use related tables + login logs.
     *
     * @return Collection<int, int>
     */
    private function schoolUserIds(int $schoolID): Collection
    {
        if (Schema::hasColumn('users', 'schoolID')) {
            return User::where('schoolID', $schoolID)->pluck('id')->filter()->values();
        }

        $school = School::find($schoolID);
        $usernames = collect();
        if ($school && filled($school->registration_number)) {
            $usernames->push($school->registration_number);
        }

        $usernames = $usernames
            ->merge(Teacher::where('schoolID', $schoolID)->pluck('employee_number'))
            ->merge(OtherStaff::where('schoolID', $schoolID)->pluck('employee_number'))
            ->merge(Watchman::where('schoolID', $schoolID)->pluck('phone_number'))
            ->merge(ParentModel::where('schoolID', $schoolID)->pluck('phone'))
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '' && strtolower($v) !== 'null')
            ->unique()
            ->values();

        $idsFromLogs = UserLog::where('schoolID', $schoolID)
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id')
            ->filter()
            ->values();

        $idsFromNames = $usernames->isNotEmpty()
            ? User::whereIn('name', $usernames->all())->pluck('id')
            : collect();

        return $idsFromNames->merge($idsFromLogs)->filter()->unique()->values();
    }

    /* ───────────────── System Setting ───────────────── */

    public function settings()
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        $prefs = [
            'notify_new_tickets' => SystemSetting::getValue($this->prefKey($schoolID, 'notify_new_tickets'), '1') === '1',
            'notify_failed_logins' => SystemSetting::getValue($this->prefKey($schoolID, 'notify_failed_logins'), '0') === '1',
            'session_idle_minutes' => (int) SystemSetting::getValue($this->prefKey($schoolID, 'session_idle_minutes'), '120'),
            'require_strong_password' => SystemSetting::getValue($this->prefKey($schoolID, 'require_strong_password'), '1') === '1',
        ];

        $stats = [
            'active_sessions' => UserLog::where('schoolID', $schoolID)->whereNull('logout_at')->count(),
            'logins_today' => UserLog::where('schoolID', $schoolID)->whereDate('login_at', today())->count(),
            'failed_logins_today' => Schema::hasTable('login_failed_attempts')
                ? LoginFailedAttempt::where('schoolID', $schoolID)->whereDate('attempted_at', today())->count()
                : 0,
            'open_tickets' => Schema::hasTable('school_support_tickets')
                ? SchoolSupportTicket::where('schoolID', $schoolID)->whereIn('status', ['open', 'in_progress', 'waiting'])->count()
                : 0,
        ];

        return view('Admin.system.settings', compact('school', 'prefs', 'stats'));
    }

    public function updateSettings(Request $request)
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        $validator = Validator::make($request->all(), [
            'student_portal_enabled' => 'nullable|boolean',
            'fingerprint_enabled' => 'nullable|boolean',
            'two_factor_enabled' => 'nullable|boolean',
            'notify_new_tickets' => 'nullable|boolean',
            'notify_failed_logins' => 'nullable|boolean',
            'require_strong_password' => 'nullable|boolean',
            'session_idle_minutes' => 'nullable|integer|min:15|max:1440',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $school->student_portal_enabled = $request->boolean('student_portal_enabled');
        if (\Illuminate\Support\Facades\Schema::hasColumn('schools', 'fingerprint_enabled')) {
            $school->fingerprint_enabled = $request->boolean('fingerprint_enabled');
        }
        $school->two_factor_enabled = $request->boolean('two_factor_enabled') ? 1 : 0;
        $school->save();

        SystemSetting::setValue($this->prefKey($schoolID, 'notify_new_tickets'), $request->boolean('notify_new_tickets') ? '1' : '0');
        SystemSetting::setValue($this->prefKey($schoolID, 'notify_failed_logins'), $request->boolean('notify_failed_logins') ? '1' : '0');
        SystemSetting::setValue($this->prefKey($schoolID, 'require_strong_password'), $request->boolean('require_strong_password') ? '1' : '0');
        SystemSetting::setValue(
            $this->prefKey($schoolID, 'session_idle_minutes'),
            (string) max(15, min(1440, (int) $request->input('session_idle_minutes', 120)))
        );

        return back()->with('success', 'System settings saved successfully.');
    }

    /* ───────────────── Logs ───────────────── */

    public function logs(Request $request)
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        $q = UserLog::where('schoolID', $schoolID)->withCount('activities')->latest('id');

        if ($request->filled('user_type')) {
            $q->where('user_type', $request->input('user_type'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->input('search') . '%';
            $q->where(function ($inner) use ($term) {
                $inner->where('username', 'like', $term)
                    ->orWhere('ip_address', 'like', $term)
                    ->orWhere('browser', 'like', $term)
                    ->orWhere('os', 'like', $term);
            });
        }
        if ($request->filled('from')) {
            $q->whereDate('login_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $q->whereDate('login_at', '<=', $request->input('to'));
        }

        $logs = $q->paginate(25)->withQueryString();

        $summary = [
            'total' => UserLog::where('schoolID', $schoolID)->count(),
            'today' => UserLog::where('schoolID', $schoolID)->whereDate('login_at', today())->count(),
            'online' => UserLog::where('schoolID', $schoolID)->whereNull('logout_at')->count(),
            'failed_today' => Schema::hasTable('login_failed_attempts')
                ? LoginFailedAttempt::where('schoolID', $schoolID)->whereDate('attempted_at', today())->count()
                : 0,
        ];

        $trackFailed = SystemSetting::getValue($this->prefKey($schoolID, 'notify_failed_logins'), '0') === '1';
        $failedAttempts = collect();
        if ($trackFailed && Schema::hasTable('login_failed_attempts')) {
            $failedAttempts = LoginFailedAttempt::where('schoolID', $schoolID)
                ->latest('attempted_at')
                ->limit(25)
                ->get();
        }

        return view('Admin.system.logs', compact('school', 'logs', 'summary', 'trackFailed', 'failedAttempts'));
    }

    public function logDetails($id)
    {
        $schoolID = $this->schoolId();
        $log = UserLog::where('schoolID', $schoolID)->with('activities')->findOrFail($id);

        return view('Admin.system.log_details', [
            'school' => $this->school(),
            'log' => $log,
        ]);
    }

    /* ───────────────── User Sessions ───────────────── */

    public function sessions(Request $request)
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        // Mark stale sessions (idle > 12h) as logged out for cleaner UI
        UserLog::where('schoolID', $schoolID)
            ->whereNull('logout_at')
            ->where('login_at', '<', now()->subHours(12))
            ->update(['logout_at' => now()]);

        $q = UserLog::where('schoolID', $schoolID)
            ->whereNull('logout_at')
            ->latest('login_at');

        if ($request->filled('user_type')) {
            $q->where('user_type', $request->input('user_type'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->input('search') . '%';
            $q->where(function ($inner) use ($term) {
                $inner->where('username', 'like', $term)
                    ->orWhere('ip_address', 'like', $term);
            });
        }

        $sessions = $q->paginate(30)->withQueryString();

        return view('Admin.system.sessions', compact('school', 'sessions'));
    }

    public function forceLogoutSession($id)
    {
        $schoolID = $this->schoolId();
        $log = UserLog::where('schoolID', $schoolID)->whereNull('logout_at')->findOrFail($id);
        $log->logout_at = now();
        $log->save();

        return back()->with('success', 'Session ended for ' . ($log->username ?: 'user') . '.');
    }

    public function forceLogoutAll()
    {
        $schoolID = $this->schoolId();
        $currentUserId = Session::get('user_id') ?: Session::get('adminID');

        $q = UserLog::where('schoolID', $schoolID)->whereNull('logout_at');
        if ($currentUserId) {
            $q->where(function ($inner) use ($currentUserId) {
                $inner->where('user_id', '!=', $currentUserId)->orWhereNull('user_id');
            });
        }
        $count = $q->update(['logout_at' => now()]);

        return back()->with('success', "Ended {$count} active session(s). Your current session was kept.");
    }

    /* ───────────────── OTP Management ───────────────── */

    public function otp()
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        $usersWithRemember = 0;
        if (Schema::hasColumn('users', 'otp_remember_token')) {
            $userIds = $this->schoolUserIds($schoolID);
            if ($userIds->isNotEmpty()) {
                $usersWithRemember = User::whereIn('id', $userIds->all())
                    ->whereNotNull('otp_remember_token')
                    ->where('otp_remember_token', '!=', '')
                    ->count();
            }
        }

        $blocks = collect();
        if (Schema::hasTable('otp_phone_blocks')) {
            $blocks = OtpPhoneBlock::query()
                ->where('is_blocked', true)
                ->latest('id')
                ->limit(50)
                ->get();
        }

        $recentLogins = UserLog::where('schoolID', $schoolID)
            ->where('user_type', 'Admin')
            ->latest('login_at')
            ->limit(10)
            ->get();

        return view('Admin.system.otp', compact('school', 'usersWithRemember', 'blocks', 'recentLogins'));
    }

    public function clearOtpRemember(Request $request)
    {
        $school = $this->school();
        if (!Schema::hasColumn('users', 'otp_remember_token')) {
            return back()->with('error', 'OTP remember token is not available in this installation.');
        }

        $userIds = $this->schoolUserIds((int) $school->schoolID);
        if ($userIds->isEmpty()) {
            return back()->with('success', 'Cleared OTP remember token for 0 user(s).');
        }

        $scope = $request->input('scope', 'all');
        $q = User::whereIn('id', $userIds->all())->whereNotNull('otp_remember_token');

        if ($scope === 'user' && $request->filled('user_id')) {
            $targetId = (int) $request->input('user_id');
            if (!$userIds->contains($targetId)) {
                return back()->with('error', 'Selected user is not part of this school.');
            }
            $q->where('id', $targetId);
        }

        $count = $q->update(['otp_remember_token' => null]);

        return back()->with('success', "Cleared OTP remember token for {$count} user(s). They will need OTP on next login if 2FA is enabled.");
    }

    public function releaseOtpBlock($id)
    {
        $schoolID = $this->schoolId();
        if (!Schema::hasTable('otp_phone_blocks')) {
            return back()->with('error', 'OTP blocks table not found.');
        }

        $block = OtpPhoneBlock::findOrFail($id);
        $block->is_blocked = false;
        $block->released_at = now();
        $block->released_by = Session::get('admin_name') ?: Session::get('name') ?: 'School Admin';
        $block->save();

        return back()->with('success', 'OTP phone block released for ' . ($block->phone ?: 'number') . '.');
    }

    /* ───────────────── Support Tickets ───────────────── */

    public function tickets(Request $request)
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        $q = SchoolSupportTicket::where('schoolID', $schoolID)->latest('id');
        if ($request->filled('status')) {
            $q->where('status', $request->input('status'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->input('search') . '%';
            $q->where(function ($inner) use ($term) {
                $inner->where('subject', 'like', $term)->orWhere('description', 'like', $term);
            });
        }

        $tickets = $q->paginate(20)->withQueryString();
        $counts = [
            'open' => SchoolSupportTicket::where('schoolID', $schoolID)->where('status', 'open')->count(),
            'in_progress' => SchoolSupportTicket::where('schoolID', $schoolID)->where('status', 'in_progress')->count(),
            'closed' => SchoolSupportTicket::where('schoolID', $schoolID)->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return view('Admin.system.tickets', compact('school', 'tickets', 'counts'));
    }

    public function createTicket()
    {
        return view('Admin.system.ticket_create', [
            'school' => $this->school(),
            'categories' => SchoolSupportTicket::CATEGORIES,
            'priorities' => SchoolSupportTicket::PRIORITIES,
        ]);
    }

    public function storeTicket(Request $request)
    {
        $school = $this->school();
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:200',
            'category' => 'required|in:' . implode(',', array_keys(SchoolSupportTicket::CATEGORIES)),
            'priority' => 'required|in:' . implode(',', array_keys(SchoolSupportTicket::PRIORITIES)),
            'description' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ticket = SchoolSupportTicket::create([
            'schoolID' => $school->schoolID,
            'created_by_user_id' => Session::get('user_id') ?: Session::get('adminID'),
            'created_by_name' => Session::get('admin_name') ?: Session::get('name') ?: 'Admin',
            'subject' => $request->input('subject'),
            'category' => $request->input('category'),
            'priority' => $request->input('priority'),
            'status' => 'open',
            'description' => $request->input('description'),
        ]);

        return redirect()
            ->route('admin.system.tickets.show', $ticket->id)
            ->with('success', 'Support ticket created.');
    }

    public function showTicket($id)
    {
        $school = $this->school();
        $ticket = SchoolSupportTicket::where('schoolID', $school->schoolID)
            ->with(['replies' => function ($q) {
                $q->where(function ($inner) {
                    $inner->where('is_internal', false)->orWhereNull('is_internal');
                });
            }])
            ->findOrFail($id);

        return view('Admin.system.ticket_show', [
            'school' => $school,
            'ticket' => $ticket,
            'statuses' => SchoolSupportTicket::STATUSES,
        ]);
    }

    public function replyTicket(Request $request, $id)
    {
        $school = $this->school();
        $ticket = SchoolSupportTicket::where('schoolID', $school->schoolID)->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:5000',
            'status' => 'nullable|in:' . implode(',', array_keys(SchoolSupportTicket::STATUSES)),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        SchoolSupportTicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Session::get('user_id') ?: Session::get('adminID'),
            'user_name' => Session::get('admin_name') ?: Session::get('name') ?: 'Admin',
            'user_type' => 'Admin',
            'message' => $request->input('message'),
            'is_internal' => false,
        ]);

        if ($request->filled('status')) {
            $ticket->status = $request->input('status');
            if (in_array($ticket->status, ['resolved', 'closed'], true)) {
                $ticket->closed_at = now();
            } else {
                $ticket->closed_at = null;
            }
            $ticket->save();
        } elseif ($ticket->status === 'open') {
            $ticket->status = 'in_progress';
            $ticket->save();
        }

        return back()->with('success', 'Reply added.');
    }

    public function closeTicket($id)
    {
        $school = $this->school();
        $ticket = SchoolSupportTicket::where('schoolID', $school->schoolID)->findOrFail($id);
        $ticket->status = 'closed';
        $ticket->closed_at = now();
        $ticket->save();

        return back()->with('success', 'Ticket closed.');
    }

    /* ───────────────── Security Overview ───────────────── */

    public function security()
    {
        $school = $this->school();
        $schoolID = (int) $school->schoolID;

        $trackFailed = SystemSetting::getValue($this->prefKey($schoolID, 'notify_failed_logins'), '0') === '1';
        $failedToday = 0;
        $failed7d = 0;
        $failedAttempts = collect();
        if (Schema::hasTable('login_failed_attempts')) {
            $failedToday = LoginFailedAttempt::where('schoolID', $schoolID)->whereDate('attempted_at', today())->count();
            $failed7d = LoginFailedAttempt::where('schoolID', $schoolID)->where('attempted_at', '>=', now()->subDays(7))->count();
            if ($trackFailed) {
                $failedAttempts = LoginFailedAttempt::where('schoolID', $schoolID)
                    ->latest('attempted_at')
                    ->limit(20)
                    ->get();
            }
        }

        $overview = [
            'two_factor' => (bool) $school->two_factor_enabled,
            'portal' => (bool) $school->student_portal_enabled,
            'sms' => $school->isSmsEnabled(),
            'login_status' => $school->login_status ?? 'Active',
            'active_sessions' => UserLog::where('schoolID', $schoolID)->whereNull('logout_at')->count(),
            'logins_7d' => UserLog::where('schoolID', $schoolID)->where('login_at', '>=', now()->subDays(7))->count(),
            'devices_7d' => UserLog::where('schoolID', $schoolID)
                ->where('login_at', '>=', now()->subDays(7))
                ->distinct('device_type')
                ->count('device_type'),
            'failed_today' => $failedToday,
            'failed_7d' => $failed7d,
            'track_failed' => $trackFailed,
            'open_tickets' => Schema::hasTable('school_support_tickets')
                ? SchoolSupportTicket::where('schoolID', $schoolID)->whereIn('status', ['open', 'in_progress', 'waiting'])->count()
                : 0,
        ];

        $recent = UserLog::where('schoolID', $schoolID)->latest('login_at')->limit(8)->get();

        return view('Admin.system.security', compact('school', 'overview', 'recent', 'failedAttempts', 'trackFailed'));
    }
}
