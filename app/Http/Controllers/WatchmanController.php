<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolVisitor;
use App\Models\User;
use App\Models\Watchman;
use App\Services\SmsService;
use App\Services\WatchmanStaffService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class WatchmanController extends Controller
{
    public function manage()
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $schoolID = Session::get('schoolID');
        // Watchman is registered as Other Staff (full staff profile), not a separate menu.
        $watchmanService = app(WatchmanStaffService::class);
        $watchmanService->ensureWatchmanProfession($schoolID);
        // Restore legacy watchmen rows into Other Staff so old accounts reappear in Manage Staff.
        $watchmanService->syncLegacyWatchmenToStaff($schoolID);

        return redirect()->route('manageTeachers', [
            'tab' => 'staff',
            'section' => 'view-staff',
            'position' => 'watchman',
        ])->with('success', 'Watchman accounts are listed under Other Staff (Watchman position).');
    }

    public function get($id)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $schoolID = Session::get('schoolID');
        $watchman = Watchman::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$watchman) {
            return response()->json(['success' => false, 'message' => 'Watchman not found'], 404);
        }

        return response()->json(['success' => true, 'watchman' => $watchman]);
    }

    public function update(Request $request)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $schoolID = Session::get('schoolID');

        $validator = Validator::make($request->all(), [
            'id'           => 'required|integer',
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'status'       => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $watchman = Watchman::where('schoolID', $schoolID)->where('id', $request->id)->first();
        if (!$watchman) {
            return response()->json(['success' => false, 'message' => 'Watchman not found'], 404);
        }

        $newEmail = $request->email ?: ($request->phone_number . '@watchman.local');
        $oldPhone = $watchman->phone_number;

        $uniqueValidator = Validator::make($request->all(), [
            'phone_number' => 'unique:watchmen,phone_number,' . $watchman->id . '|unique:users,name,' . $oldPhone . ',name',
            'email'        => 'unique:users,email,' . $watchman->email . ',email',
        ]);

        if ($uniqueValidator->fails()) {
            return response()->json(['success' => false, 'errors' => $uniqueValidator->errors()], 422);
        }

        DB::transaction(function () use ($request, $watchman, $newEmail, $oldPhone) {
            $watchman->update([
                'first_name'   => $request->first_name,
                'last_name'    => $request->last_name,
                'phone_number' => $request->phone_number,
                'email'        => $newEmail,
                'status'       => $request->status,
            ]);

            $user = User::where('user_type', 'Watchman')->where('name', $oldPhone)->first();
            if ($user) {
                $user->name = $request->phone_number;
                $user->email = $newEmail;
                $user->password = Hash::make($request->first_name);
                $user->save();
            }
        });

        return response()->json(['success' => true, 'message' => 'Watchman updated successfully.']);
    }

    public function destroy($id)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $schoolID = Session::get('schoolID');
        $watchman = Watchman::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$watchman) {
            return response()->json(['success' => false, 'message' => 'Watchman not found'], 404);
        }

        DB::transaction(function () use ($watchman) {
            User::where('user_type', 'Watchman')
                ->where(function ($q) use ($watchman) {
                    $q->where('name', $watchman->phone_number);
                    if ($watchman->email) {
                        $q->orWhere('email', $watchman->email);
                    }
                })
                ->delete();
            $watchman->delete();
        });

        return response()->json(['success' => true, 'message' => 'Watchman deleted successfully.']);
    }

    public function store(Request $request)
    {
        // Incomplete watchman-only registration is disabled.
        // Watchmen must be registered as Other Staff with the full staff profile.
        return redirect()->route('manageTeachers', [
            'tab' => 'staff',
            'section' => 'add-staff',
            'position' => 'watchman',
        ]);
    }

    public function dashboard()
    {
        $userType = Session::get('user_type');
        if ($userType !== 'Watchman') {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        return redirect()->route('watchman.visitors');
    }

    public function visitors()
    {
        $userType = Session::get('user_type');
        if ($userType !== 'Watchman') {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $school = School::find(Session::get('schoolID'));

        return view('Watchman.visitors', [
            'school' => $school,
            'watchmanName' => Session::get('watchman_name', 'Watchman'),
        ]);
    }

    public function todayVisitors()
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');
        if (!$userType || $userType !== 'Watchman' || !$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $today = Carbon::today()->toDateString();
        $visitors = SchoolVisitor::where('schoolID', $schoolID)
            ->whereDate('visit_date', $today)
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $visitors->map(function ($visitor) {
                return [
                    'visitorID' => $visitor->visitorID,
                    'visitDate' => $visitor->visit_date ? $visitor->visit_date->format('Y-m-d') : null,
                    'name' => $visitor->name,
                    'contact' => $visitor->contact,
                    'occupation' => $visitor->occupation,
                    'reason' => $visitor->reason,
                    'officeVisited' => $visitor->office_visited ?? null,
                    'signedInAt' => $visitor->signed_in_at ? $visitor->signed_in_at->format('Y-m-d H:i') : null,
                    'signedOutAt' => $visitor->signed_out_at ? $visitor->signed_out_at->format('Y-m-d H:i') : null,
                    'signature' => $visitor->signature,
                ];
            }),
        ]);
    }

    public function storeVisitors(Request $request)
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');
        if (!$userType || $userType !== 'Watchman' || !$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $names = $request->input('name', []);
        $contacts = $request->input('contact', []);
        $occupations = $request->input('occupation', []);
        $reasons = $request->input('reason', []);
        $offices = $request->input('office_visited', []);
        $signatures = $request->input('signature', []);

        $today = Carbon::today()->toDateString();
        $now = now();
        $rows = [];
        $hasOffice = Schema::hasColumn('school_visitors', 'office_visited');
        $hasSignedIn = Schema::hasColumn('school_visitors', 'signed_in_at');

        foreach ($names as $index => $name) {
            $trimmed = trim((string) $name);
            if ($trimmed === '') {
                continue;
            }
            $row = [
                'schoolID' => $schoolID,
                'visit_date' => $today,
                'name' => $trimmed,
                'contact' => isset($contacts[$index]) ? trim((string) $contacts[$index]) : null,
                'occupation' => isset($occupations[$index]) ? trim((string) $occupations[$index]) : null,
                'reason' => isset($reasons[$index]) ? trim((string) $reasons[$index]) : null,
                'signature' => isset($signatures[$index]) ? $signatures[$index] : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if ($hasOffice) {
                $row['office_visited'] = isset($offices[$index]) ? trim((string) $offices[$index]) : null;
            }
            if ($hasSignedIn) {
                $row['signed_in_at'] = $now;
            }
            $rows[] = $row;
        }

        if (empty($rows)) {
            return response()->json(['success' => false, 'message' => 'Please enter at least one visitor.'], 422);
        }

        DB::table('school_visitors')->insert($rows);

        $smsStatusMessage = null;
        try {
            $school = School::find($schoolID);
            $schoolPhone = $school->phone ?? null;
            if ($schoolPhone) {
                $smsService = new SmsService();
                $allSent = true;
                foreach ($rows as $row) {
                    $message = '';
                    if (!($school && $school->senderID)) {
                        $message .= ($school->school_name ?? 'Shule') . ': ';
                    }
                    $message .= 'Mgeni mpya ameingia Shuleni jina: ' . $row['name']
                        . ', lengo: ' . ($row['reason'] ?? 'N/A')
                        . ', simu: ' . ($row['contact'] ?? 'N/A');
                    $smsResult = $smsService->sendSms($schoolPhone, $message);
                    if (!$smsResult['success']) {
                        $allSent = false;
                        Log::error('Visitor SMS failed: ' . ($smsResult['message'] ?? 'Unknown error'));
                    }
                }
                if (!$allSent) {
                    $smsStatusMessage = 'SMS haikutumwa kwa baadhi ya wageni.';
                } else {
                    $smsStatusMessage = 'SMS imetumwa kwa namba ya shule: ' . $schoolPhone;
                }
            } else {
                $smsStatusMessage = 'SMS haikutumwa kwa sababu namba ya simu ya shule haipo kwenye jedwali la shule.';
                Log::warning('Visitor SMS skipped: school phone missing.');
            }
        } catch (\Exception $e) {
            Log::error('Visitor SMS error: ' . $e->getMessage());
            $smsStatusMessage = 'SMS haikutumwa kutokana na hitilafu ya mfumo.';
        }

        $message = 'Visitors recorded successfully.';
        if ($smsStatusMessage) {
            $message .= ' ' . $smsStatusMessage;
        }

        return response()->json(['success' => true, 'message' => $message]);
    }
}
