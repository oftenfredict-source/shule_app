<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolSupportTicket;
use App\Models\SchoolSupportTicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SuperAdminSupportTicketController extends Controller
{
    private function ensureSuperAdmin()
    {
        if (Session::get('user_type') !== 'SuperAdmin') {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access. Please login as Super Admin.',
                ], 403);
            }

            return redirect()->route('login')->with('error', 'Unauthorized access. Please login as Super Admin.');
        }

        return null;
    }

    private function tableReady(): bool
    {
        return Schema::hasTable('school_support_tickets');
    }

    public function index(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->tableReady()) {
            return view('SuperAdmin.support_tickets', [
                'tickets' => collect(),
                'counts' => ['open' => 0, 'in_progress' => 0, 'waiting' => 0, 'closed' => 0],
                'schools' => collect(),
                'tableMissing' => true,
            ]);
        }

        $q = SchoolSupportTicket::with('school')->latest('id');

        if ($request->filled('status')) {
            $q->where('status', $request->input('status'));
        }
        if ($request->filled('priority')) {
            $q->where('priority', $request->input('priority'));
        }
        if ($request->filled('schoolID')) {
            $q->where('schoolID', (int) $request->input('schoolID'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->input('search') . '%';
            $q->where(function ($inner) use ($term) {
                $inner->where('subject', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('created_by_name', 'like', $term);
            });
        }

        $tickets = $q->paginate(25)->withQueryString();

        $counts = [
            'open' => SchoolSupportTicket::where('status', 'open')->count(),
            'in_progress' => SchoolSupportTicket::where('status', 'in_progress')->count(),
            'waiting' => SchoolSupportTicket::where('status', 'waiting')->count(),
            'closed' => SchoolSupportTicket::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $schools = School::orderBy('school_name')->get(['schoolID', 'school_name', 'registration_number']);

        return view('SuperAdmin.support_tickets', compact('tickets', 'counts', 'schools'));
    }

    public function show($id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->tableReady()) {
            abort(404);
        }

        $ticket = SchoolSupportTicket::with(['school', 'replies'])->findOrFail($id);

        return view('SuperAdmin.support_ticket_show', [
            'ticket' => $ticket,
            'statuses' => SchoolSupportTicket::STATUSES,
        ]);
    }

    public function reply(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->tableReady()) {
            abort(404);
        }

        $ticket = SchoolSupportTicket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:5000',
            'status' => 'nullable|in:' . implode(',', array_keys(SchoolSupportTicket::STATUSES)),
            'is_internal' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        SchoolSupportTicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Session::get('userID') ?: Session::get('id'),
            'user_name' => Session::get('user_name') ?: Session::get('name') ?: 'Super Admin',
            'user_type' => 'SuperAdmin',
            'message' => $request->input('message'),
            'is_internal' => $request->boolean('is_internal'),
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

    public function updateStatus(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->tableReady()) {
            abort(404);
        }

        $ticket = SchoolSupportTicket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:' . implode(',', array_keys(SchoolSupportTicket::STATUSES)),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $ticket->status = $request->input('status');
        if (in_array($ticket->status, ['resolved', 'closed'], true)) {
            $ticket->closed_at = now();
        } else {
            $ticket->closed_at = null;
        }
        $ticket->save();

        return back()->with('success', 'Ticket status updated.');
    }
}
