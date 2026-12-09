<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $schoolID = Session::get('schoolID');
        $selectedYear = $request->input('year', date('Y'));
        
        $expenses = Expense::where('schoolID', $schoolID)
            ->whereYear('date', $selectedYear)
            ->orderBy('date', 'desc')
            ->get();
        
        // Calculate totals for dashboard cards
        $today = date('Y-m-d');
        $totalToday = Expense::where('schoolID', $schoolID)->whereDate('date', $today)->sum('amount');
        $totalWeek = Expense::where('schoolID', $schoolID)->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])->sum('amount');
        $totalMonth = Expense::where('schoolID', $schoolID)->whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('amount');
        $totalYear = Expense::where('schoolID', $schoolID)->whereYear('date', $selectedYear)->sum('amount');

        // Dynamic years for filter
        $availableYears = Expense::where('schoolID', $schoolID)
            ->selectRaw('YEAR(date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        if (!in_array(date('Y'), $availableYears)) array_unshift($availableYears, date('Y'));

        return view('accountant.expenses.index', compact('expenses', 'totalToday', 'totalWeek', 'totalMonth', 'totalYear', 'selectedYear', 'availableYears'));
    }

    public function create()
    {
        $schoolID = Session::get('schoolID');
        $categoryNames = $this->expenseCategoryNames($schoolID);

        $year = date('Y');
        $categories = [];
        foreach ($categoryNames as $name) {
            $budget = \App\Models\Budget::where('schoolID', $schoolID)
                ->where('budget_category', $name)
                ->where('fiscal_year', $year)
                ->where('status', 'Active')
                ->first();

            $categories[] = [
                'name' => $name,
                'remaining' => $budget ? $budget->remaining_amount : 0
            ];
        }

        $lastExpense = Expense::where('schoolID', $schoolID)->latest()->first();
        $sequence = $lastExpense ? ($lastExpense->id + 1) : 1;
        $voucherPreview = "PCV-{$year}-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);

        $transportRoutes = $this->transportRoutesForSchool($schoolID);
        $transportVehicles = $this->transportVehiclesForSchool($schoolID);

        return view('accountant.expenses.create', compact(
            'categories',
            'voucherPreview',
            'transportRoutes',
            'transportVehicles'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'voucher_type' => 'required',
            'expense_category' => 'required',
            'amount' => 'required|numeric|min:0',
            'payment_account' => 'required',
            'transport_route_id' => 'nullable|integer',
            'transport_vehicle_id' => 'nullable|integer',
        ]);

        $year = date('Y', strtotime($request->date));
        $schoolID = Session::get('schoolID');
        $category = $request->expense_category;
        $amount = $request->amount;
        $isTransport = $this->resolveIsTransport($request);

        // Check for active budget for this category and year
        $budget = \App\Models\Budget::where('schoolID', $schoolID)
            ->where('budget_category', $category)
            ->where('fiscal_year', $year)
            ->where('status', 'Active')
            ->first();

        if (!$budget) {
            return redirect()->back()->withInput()->withErrors(['expense_category' => 'No budget defined for this category and year. Please define a budget first.']);
        }
        if ($budget->remaining_amount < $amount) {
            return redirect()->back()->withInput()->withErrors(['amount' => 'Insufficient budget for this category. Remaining: ' . number_format($budget->remaining_amount, 2) . ' TZS']);
        }

        // Simple sequence generation based on count + 1 for now.
        $count = Expense::whereYear('date', $year)->count() + 1;
        $prefix = $request->voucher_type == 'Petty Cash Voucher' ? 'PCV' : 'PV';
        $voucherNumber = "{$prefix}-{$year}-" . str_pad($count, 3, '0', STR_PAD_LEFT);

        $expense = new Expense();
        $expense->schoolID = $schoolID;
        $expense->voucher_number = $voucherNumber;
        $expense->date = $request->date;
        $expense->voucher_type = $request->voucher_type;
        $expense->expense_category = $category;
        $expense->description = $request->description;
        $expense->amount = $amount;
        $expense->payment_account = $request->payment_account;
        $expense->entered_by = Auth::id() ?? 1; // Fallback to 1 if not logged in (testing)
        $expense->status = 'Pending';

        if (Schema::hasColumn('expenses', 'is_transport')) {
            $expense->is_transport = $isTransport;
            $expense->transport_route_id = $isTransport ? $request->input('transport_route_id') : null;
            $expense->transport_vehicle_id = $isTransport ? $request->input('transport_vehicle_id') : null;
        }

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('expenses', 'public');
            $expense->attachment = $path;
        }

        $expense->save();

        $msg = 'Expense recorded successfully. Voucher: ' . $voucherNumber;
        if ($isTransport) {
            $msg .= ' (linked to Transport).';
        }

        return redirect()->route('accountant.expenses.index')->with('success', $msg);
    }

    public function show($id)
    {
        $schoolID = Session::get('schoolID');
        $expense = Expense::where('schoolID', $schoolID)->with(['enteredBy', 'approvedBy'])->findOrFail($id);
        return view('accountant.expenses.show', compact('expense'));
    }

    public function edit($id)
    {
        $schoolID = Session::get('schoolID');
        $expense = Expense::where('schoolID', $schoolID)->findOrFail($id);
        $categories = $this->expenseCategoryNames($schoolID);
        $transportRoutes = $this->transportRoutesForSchool($schoolID);
        $transportVehicles = $this->transportVehiclesForSchool($schoolID);

        return view('accountant.expenses.edit', compact(
            'expense',
            'categories',
            'transportRoutes',
            'transportVehicles'
        ));
    }

    public function update(Request $request, $id)
    {
        $schoolID = Session::get('schoolID');
        $expense = Expense::where('schoolID', $schoolID)->findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'voucher_type' => 'required',
            'expense_category' => 'required',
            'amount' => 'required|numeric|min:0',
            'payment_account' => 'required',
            'transport_route_id' => 'nullable|integer',
            'transport_vehicle_id' => 'nullable|integer',
        ]);

        $isTransport = $this->resolveIsTransport($request);

        $expense->date = $request->date;
        $expense->voucher_type = $request->voucher_type;
        $expense->expense_category = $request->expense_category;
        $expense->description = $request->description;
        $expense->amount = $request->amount;
        $expense->payment_account = $request->payment_account;

        if (Schema::hasColumn('expenses', 'is_transport')) {
            $expense->is_transport = $isTransport;
            $expense->transport_route_id = $isTransport ? $request->input('transport_route_id') : null;
            $expense->transport_vehicle_id = $isTransport ? $request->input('transport_vehicle_id') : null;
        }

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('expenses', 'public');
            $expense->attachment = $path;
        }

        $expense->save();

        return redirect()->route('accountant.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy($id)
    {
        $schoolID = Session::get('schoolID');
        $expense = Expense::where('schoolID', $schoolID)->findOrFail($id);
        $expense->delete();

        return redirect()->route('accountant.expenses.index')->with('success', 'Expense deleted successfully.');
    }

    public function approve($id)
    {
        $schoolID = Session::get('schoolID');
        $expense = Expense::where('schoolID', $schoolID)->findOrFail($id);

        if ($expense->status !== 'Pending') {
            return redirect()->back()->with('error', 'This expense is already ' . $expense->status);
        }

        DB::beginTransaction();
        try {
            $expense->status = 'Approved';
            $expense->approved_by = Auth::id() ?? 1;
            $expense->save();

            // Update Budget
            $year = date('Y', strtotime($expense->date));
            $budget = \App\Models\Budget::where('budget_category', $expense->expense_category)
                ->where('fiscal_year', $year)
                ->where('schoolID', Session::get('schoolID'))
                ->first();

            if ($budget) {
                $budget->spent_amount += $expense->amount;
                $budget->remaining_amount = $budget->allocated_amount - $budget->spent_amount;
                $budget->save();
            }

            DB::commit();
            return redirect()->route('accountant.expenses.index')->with('success', 'Expense approved successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error approving expense: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        $schoolID = Session::get('schoolID');
        $expense = Expense::where('schoolID', $schoolID)->findOrFail($id);

        if ($expense->status !== 'Pending') {
            return redirect()->back()->with('error', 'This expense is already ' . $expense->status);
        }

        $expense->status = 'Rejected';
        $expense->approved_by = Auth::id() ?? 1;
        $expense->save();

        return redirect()->route('accountant.expenses.index')->with('success', 'Expense rejected.');
    }

    private function expenseCategoryNames($schoolID): array
    {
        if (!DB::getSchemaBuilder()->hasTable('expense_categories')) {
            return [];
        }

        return DB::table('expense_categories')
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->orderBy('name')
            ->pluck('name')
            ->toArray();
    }

    private function resolveIsTransport(Request $request): bool
    {
        return $request->boolean('is_transport');
    }

    private function transportRoutesForSchool($schoolID)
    {
        if (!Schema::hasTable('transport_routes')) {
            return collect();
        }

        return TransportRoute::query()
            ->where('schoolID', $schoolID)
            ->when(Schema::hasColumn('transport_routes', 'status'), function ($q) {
                $q->where('status', 'Active');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'code']);
    }

    private function transportVehiclesForSchool($schoolID)
    {
        if (!Schema::hasTable('transport_vehicles')) {
            return collect();
        }

        return TransportVehicle::query()
            ->where('schoolID', $schoolID)
            ->when(Schema::hasColumn('transport_vehicles', 'status'), function ($q) {
                $q->where('status', 'Active');
            })
            ->orderBy('plate_number')
            ->get(['id', 'plate_number', 'name', 'vehicle_type']);
    }
}
