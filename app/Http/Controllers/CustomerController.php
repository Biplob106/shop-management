<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('orders')
            ->withSum('orders as total_business', 'total_price')
            ->latest()
            ->paginate(20);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'note'    => 'nullable|string',
        ]);

        Customer::create($data);

        return back()->with('success', 'কাস্টমার যোগ হয়েছে।');
    }

    public function show(Customer $customer)
    {
        $orders = $customer->orders()->with('payments')->latest()->get();
        $sales  = $customer->sales()->latest()->get();

        return view('customers.show', compact('customer', 'orders', 'sales'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'note'    => 'nullable|string',
        ]);

        $customer->update($data);

        return back()->with('success', 'কাস্টমার তথ্য আপডেট হয়েছে।');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'কাস্টমার মুছে ফেলা হয়েছে।');
    }
}
