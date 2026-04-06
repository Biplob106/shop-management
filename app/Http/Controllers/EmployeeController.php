<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::withSum(['ledger as total_wage' => fn($q) => $q->where('type', 'wage')], 'debit')
            ->withSum('ledger as total_credit', 'credit')
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(fn($e) => tap($e, fn($e) => $e->due = ($e->total_wage ?? 0) - ($e->total_credit ?? 0)));

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'role'       => 'required|string',
            'daily_wage' => 'required|numeric|min:0',
            'join_date'  => 'required|date',
        ]);

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'কর্মচারী সফলভাবে যোগ করা হয়েছে।');
    }

    public function show(Employee $employee)
    {
        $ledger      = $employee->ledger()->orderByDesc('date')->get();
        $totalDebit  = $ledger->sum('debit');
        $totalCredit = $ledger->sum('credit');
        $due         = $totalDebit - $totalCredit;

        return view('employees.show', compact('employee', 'ledger', 'totalDebit', 'totalCredit', 'due'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'role'       => 'required|string',
            'daily_wage' => 'required|numeric|min:0',
            'join_date'  => 'required|date',
            'status'     => 'required|in:active,inactive',
        ]);

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'কর্মচারী তথ্য আপডেট হয়েছে।');
    }

    public function destroy(Employee $employee)
    {
        $employee->update(['status' => 'inactive']);

        return redirect()->route('employees.index')
            ->with('success', 'কর্মচারী নিষ্ক্রিয় করা হয়েছে।');
    }

    public function dueList()
{
    $employees = Employee::where('status', 'active')
        ->withSum(['ledger as total_wage' => fn($q) => $q->where('type', 'wage')], 'debit')
        ->withSum(['ledger as total_credit' => fn($q) => $q->whereIn('type', ['salary', 'tiffin', 'advance_deduction'])], 'credit')
        ->get()
        ->map(fn($e) => tap($e, function($e) {
            $e->total_wage   = $e->total_wage ?? 0;
            $e->total_credit = $e->total_credit ?? 0;
            $e->due          = $e->total_wage - $e->total_credit;
        }))
        ->filter(fn($e) => $e->due > 0)
        ->sortByDesc('due')
        ->values();

    return view('employees.due-list', compact('employees'));
}
}