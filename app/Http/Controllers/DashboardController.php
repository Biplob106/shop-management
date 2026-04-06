<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\EmployeeTransaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $month = Carbon::now()->startOfMonth();

        $todaySales    = Sale::whereDate('date', $today)->sum('total');
        $todayOrders   = OrderPayment::whereDate('date', $today)->sum('amount');
        $todayIncome   = $todaySales + $todayOrders;

        $todaySalary   = EmployeeTransaction::whereDate('date', $today)->where('type', 'salary')->sum('amount');
        $todayExpenses = Expense::whereDate('date', $today)->sum('amount');
        $todayExpense  = $todaySalary + $todayExpenses;

        $todayProfit = $todayIncome - $todayExpense;

        $presentCount   = Attendance::whereDate('date', $today)->count();
        $totalEmployees = Employee::where('status', 'active')->count();

        $pendingOrders = Order::whereIn('status', ['pending', 'making'])->count();

        $monthSales = Sale::whereBetween('date', [$month, $today])->sum('total');

        $todayAttendance = Attendance::with('employee')
            ->whereDate('date', $today)
            ->latest()
            ->take(8)
            ->get();

        $recentOrders = Order::with('customer')->latest()->take(8)->get();

        $employeeDues = Employee::where('status', 'active')
            ->withSum(['ledger as total_wage' => fn($q) => $q->where('type', 'wage')], 'debit')
            ->withSum('ledger as total_credit', 'credit')
            ->get()
            ->map(fn($e) => (object)[
                'name'         => $e->name,
                'role'         => $e->role,
                'total_wage'   => $e->total_wage ?? 0,
                'total_credit' => $e->total_credit ?? 0,
                'due'          => ($e->total_wage ?? 0) - ($e->total_credit ?? 0),
            ])
            ->sortByDesc('due')
            ->take(10);

        return view('dashboard.index', compact(
            'todayIncome', 'todayExpense', 'todayProfit',
            'presentCount', 'totalEmployees', 'pendingOrders',
            'monthSales', 'todayAttendance', 'recentOrders', 'employeeDues'
        ));
    }
}