<?php

namespace App\Http\Controllers;

use App\Models\EmployeeTransaction;
use App\Models\EmployeeLedger;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeTransactionController extends Controller
{
    public function index(Request $request)
    {
        $type        = $request->get('type', 'all');
        $employee_id = $request->get('employee_id');

        $query = EmployeeTransaction::with('employee')->latest('date');

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        if ($employee_id) {
            $query->where('employee_id', $employee_id);
        }

        $transactions = $query->paginate(20);
        $employees    = Employee::where('status', 'active')->orderBy('name')->get();

        return view('employee-transactions.index', compact('transactions', 'employees', 'type', 'employee_id'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|in:advance,tiffin,salary',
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
            'note'         => $tx->type_bangla . ' - ৳' . $data['amount'],
        ]);

        return back()->with('success', $tx->type_bangla . ' এন্ট্রি সফল হয়েছে।');
    }

    public function destroy(EmployeeTransaction $employeeTransaction)
    {
        EmployeeLedger::where('reference_id', $employeeTransaction->id)
            ->where('type', $employeeTransaction->type)
            ->delete();

        $employeeTransaction->delete();

        return back()->with('success', 'এন্ট্রি মুছে ফেলা হয়েছে।');
    }
}
