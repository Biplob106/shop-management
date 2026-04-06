<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\OrderPayment;
use App\Models\Expense;
use App\Models\EmployeeTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));

        $sales    = Sale::whereDate('date', $date)->get();
        $payments = OrderPayment::whereDate('date', $date)->with('order.customer')->get();
        $salary   = EmployeeTransaction::whereDate('date', $date)->where('type', 'salary')->sum('amount');
        $expenses = Expense::whereDate('date', $date)->get();

        $totalIncome  = $sales->sum('total') + $payments->sum('amount');
        $totalExpense = $salary + $expenses->sum('amount');
        $profit       = $totalIncome - $totalExpense;

        return view('reports.daily', compact(
            'date', 'sales', 'payments', 'salary',
            'expenses', 'totalIncome', 'totalExpense', 'profit'
        ));
    }

    public function monthly(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        $dailyData = collect();
        $current   = $start->copy();

        while ($current <= $end) {
            $d = $current->format('Y-m-d');

            $income  = Sale::whereDate('date', $d)->sum('total')
                     + OrderPayment::whereDate('date', $d)->sum('amount');

            $expense = Expense::whereDate('date', $d)->sum('amount')
                     + EmployeeTransaction::whereDate('date', $d)->where('type', 'salary')->sum('amount');

            $dailyData->push([
                'date'    => $current->copy(),
                'income'  => $income,
                'expense' => $expense,
                'profit'  => $income - $expense,
            ]);

            $current->addDay();
        }

        return view('reports.monthly', compact('dailyData', 'month'));
    }
}
