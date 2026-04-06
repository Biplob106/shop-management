<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeTransaction;
use App\Models\EmployeeLedger;
use Illuminate\Http\Request;

class AdvanceController extends Controller
{
    public function index()
    {
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        $transactions = EmployeeTransaction::with('employee')
            ->whereIn('type', ['advance', 'tiffin'])
            ->latest('date')
            ->paginate(20);

        return view('advance.index', compact('employees', 'transactions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|in:advance,tiffin',
            'amount'      => 'required|numeric|min:1',
            'date'        => 'required|date',
            'note'        => 'nullable|string',
        ]);

        $tx = EmployeeTransaction::create($data);

        EmployeeLedger::create([
            'employee_id'  => $data['employee_id'],
            'date'         => $data['date'],
            'type'         => $data['type'],
            'reference_id' => $tx->id,
            'debit'        => 0,
            'credit'       => $data['amount'],
            'note'         => ($data['type'] === 'advance' ? 'অগ্রিম' : 'টিফিন') . ' - ৳' . $data['amount'],
        ]);

        $typeName = $data['type'] === 'advance' ? 'অগ্রিম' : 'টিফিন';

        return back()->with('success', $typeName . ' এন্ট্রি সফল হয়েছে।');
    }
}
