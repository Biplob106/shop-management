<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));

        $expenses = Expense::whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->latest('date')
            ->get();

        $categoryTotals = $expenses->groupBy('category')
            ->map(fn($g) => $g->sum('amount'));

        $total = $expenses->sum('amount');

        return view('expenses.index', compact('expenses', 'total', 'categoryTotals', 'month'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date'        => 'required|date',
            'category'    => 'required|in:wood,paint,iron,transport,other',
            'amount'      => 'required|numeric|min:1',
            'description' => 'nullable|string',
        ]);

        Expense::create($data);

        return back()->with('success', 'খরচ এন্ট্রি যোগ হয়েছে।');
    }

    public function show(Expense $expense)
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'date'        => 'required|date',
            'category'    => 'required|in:wood,paint,iron,transport,other',
            'amount'      => 'required|numeric|min:1',
            'description' => 'nullable|string',
        ]);

        $expense->update($data);

        return back()->with('success', 'খরচ আপডেট হয়েছে।');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'খরচ মুছে ফেলা হয়েছে।');
    }
}
