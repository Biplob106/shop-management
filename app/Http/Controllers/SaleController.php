<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $date  = $request->get('date');
        $query = Sale::with('customer')->latest('date');

        if ($date) {
            $query->whereDate('date', $date);
        }

        $sales      = $query->paginate(20);
        $totalToday = Sale::whereDate('date', Carbon::today())->sum('total');
        $customers  = Customer::orderBy('name')->get();

        return view('sales.index', compact('sales', 'totalToday','customers'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('sales.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id'  => 'nullable|exists:customers,id',
            'date'         => 'required|date',
            'product_name' => 'required|string',
            'qty'          => 'required|integer|min:1',
            'price'        => 'required|numeric|min:0',
            'note'         => 'nullable|string',
        ]);

        $data['total'] = $data['qty'] * $data['price'];

        Sale::create($data);

        return back()->with('success', 'বিক্রয় এন্ট্রি সফল হয়েছে।');
    }

    public function show(Sale $sale)
    {
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $customers = Customer::orderBy('name')->get();

        return view('sales.edit', compact('sale', 'customers'));
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'customer_id'  => 'nullable|exists:customers,id',
            'date'         => 'required|date',
            'product_name' => 'required|string',
            'qty'          => 'required|integer|min:1',
            'price'        => 'required|numeric|min:0',
            'note'         => 'nullable|string',
        ]);

        $data['total'] = $data['qty'] * $data['price'];

        $sale->update($data);

        return back()->with('success', 'বিক্রয় আপডেট হয়েছে।');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'বিক্রয় মুছে ফেলা হয়েছে।');
    }
}
