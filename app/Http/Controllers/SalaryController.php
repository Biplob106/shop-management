<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeTransaction;
use App\Models\EmployeeLedger;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $employees = Employee::where('status', 'active')
            ->withSum(['ledger as total_wage'   => fn($q) => $q->where('type', 'wage')], 'debit')
            ->withSum(['ledger as total_advance' => fn($q) => $q->where('type', 'advance')], 'credit')
            ->withSum(['ledger as total_tiffin'  => fn($q) => $q->where('type', 'tiffin')], 'credit')
            ->withSum(['ledger as total_salary'  => fn($q) => $q->where('type', 'salary')], 'credit')
            ->withSum(['ledger as total_advance_deduction' => fn($q) => $q->where('type', 'advance_deduction')], 'credit')
            ->orderBy('name')
            ->get()
            ->map(function ($e) {
                $e->total_advance_taken    = $e->total_advance ?? 0;
                $e->total_advance_deducted = $e->total_advance_deduction ?? 0;
                $e->advance_remaining      = $e->total_advance_taken - $e->total_advance_deducted;

                $e->total_credit = ($e->total_salary ?? 0)
                    + ($e->total_tiffin ?? 0)
                    + ($e->total_advance_deduction ?? 0);

                $e->due = ($e->total_wage ?? 0) - $e->total_credit;

                return $e;
            });

        return view('salary.index', compact('employees'));
    }

    public function pay(Request $request)
    {
        $data = $request->validate([
            'employee_id'    => 'required|exists:employees,id',
            'amount'         => 'required|numeric|min:1',
            'date'           => 'required|date',
            'advance_deduct' => 'nullable|numeric|min:0',
            'note'           => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($data['employee_id']);

        // অগ্রিম কাটা validation
        if (!empty($data['advance_deduct']) && $data['advance_deduct'] > 0) {
            $advanceTaken    = $employee->ledger()->where('type', 'advance')->sum('credit');
            $advanceDeducted = $employee->ledger()->where('type', 'advance_deduction')->sum('credit');
            $advanceRemaining = $advanceTaken - $advanceDeducted;

            if ($advanceRemaining <= 0) {
                return back()->with('error', 'এই কর্মচারীর কোনো অগ্রিম বাকি নেই।');
            }

            if ($data['advance_deduct'] > $advanceRemaining) {
                return back()->with('error', 'অগ্রিম কাটার পরিমাণ বাকি অগ্রিমের (৳' . number_format($advanceRemaining, 0) . ') বেশি হতে পারবে না।');
            }
        }

        $tx = EmployeeTransaction::create([
            'employee_id' => $employee->id,
            'date'        => $data['date'],
            'type'        => 'salary',
            'amount'      => $data['amount'],
            'note'        => $data['note'] ?? 'বেতন পরিশোধ',
        ]);

        EmployeeLedger::create([
            'employee_id'  => $employee->id,
            'date'         => $data['date'],
            'type'         => 'salary',
            'reference_id' => $tx->id,
            'debit'        => 0,
            'credit'       => $data['amount'],
            'note'         => 'বেতন পরিশোধ - ৳' . $data['amount'],
        ]);

        if (!empty($data['advance_deduct']) && $data['advance_deduct'] > 0) {
            EmployeeLedger::create([
                'employee_id'  => $employee->id,
                'date'         => $data['date'],
                'type'         => 'advance_deduction',
                'reference_id' => $tx->id,
                'debit'        => 0,
                'credit'       => $data['advance_deduct'],
                'note'         => 'অগ্রিম কর্তন',
            ]);
        }

        return back()->with('success', $employee->name . '-এর বেতন পরিশোধ হয়েছে।');
    }

    public function history(Employee $employee)
    {
        $transactions = EmployeeTransaction::where('employee_id', $employee->id)
            ->where('type', 'salary')
            ->latest('date')
            ->get();

        return view('salary.history', compact('employee', 'transactions'));
    }

    public function editTransaction(EmployeeTransaction $employeeTransaction)
    {
        $employee = $employeeTransaction->employee;
        return view('salary.edit-transaction', compact('employeeTransaction', 'employee'));
    }

    public function updateTransaction(Request $request, EmployeeTransaction $employeeTransaction)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date',
            'note'   => 'nullable|string',
        ]);

        EmployeeLedger::where('reference_id', $employeeTransaction->id)
            ->where('type', 'salary')
            ->update([
                'credit' => $data['amount'],
                'date'   => $data['date'],
                'note'   => 'বেতন পরিশোধ - ৳' . $data['amount'],
            ]);

        $employeeTransaction->update($data);

        return redirect()->route('salary.history', $employeeTransaction->employee_id)
            ->with('success', 'বেতন এন্ট্রি আপডেট হয়েছে।');
    }

    public function deleteTransaction(EmployeeTransaction $employeeTransaction)
    {
        EmployeeLedger::where('reference_id', $employeeTransaction->id)
            ->whereIn('type', ['salary', 'advance_deduction'])
            ->delete();

        $employeeTransaction->delete();

        return back()->with('success', 'বেতন এন্ট্রি মুছে ফেলা হয়েছে।');
    }
}
