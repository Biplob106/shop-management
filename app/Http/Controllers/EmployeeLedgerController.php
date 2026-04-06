<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeLedger;
use Illuminate\Http\Request;

class EmployeeLedgerController extends Controller
{
    public function index(Request $request)
    {
        $employee_id = $request->get('employee_id');
        $employees   = Employee::where('status', 'active')->orderBy('name')->get();

        $ledger = collect();
        $employee = null;
        $totalDebit = 0;
        $totalCredit = 0;
        $due = 0;

        if ($employee_id) {
            $employee    = Employee::findOrFail($employee_id);
            $ledger      = EmployeeLedger::with('employee')
                ->where('employee_id', $employee_id)
                ->orderByDesc('date')
                ->get();
            $totalDebit  = $ledger->sum('debit');
            $totalCredit = $ledger->sum('credit');
            $due         = $totalDebit - $totalCredit;
        }

        return view('employee-ledger.index', compact(
            'employees', 'ledger', 'employee',
            'totalDebit', 'totalCredit', 'due', 'employee_id'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date'        => 'required|date',
            'type'        => 'required|in:wage,advance,tiffin,salary,advance_deduction',
            'debit'       => 'nullable|numeric|min:0',
            'credit'      => 'nullable|numeric|min:0',
            'note'        => 'nullable|string',
        ]);

        $data['debit']  = $data['debit']  ?? 0;
        $data['credit'] = $data['credit'] ?? 0;

        EmployeeLedger::create($data);

        return back()->with('success', 'লেজার এন্ট্রি যোগ হয়েছে।');
    }

    public function destroy(EmployeeLedger $employeeLedger)
    {
        $employeeLedger->delete();

        return back()->with('success', 'লেজার এন্ট্রি মুছে ফেলা হয়েছে।');
    }
}
