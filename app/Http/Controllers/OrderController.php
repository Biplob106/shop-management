<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Customer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $query  = Order::with('customer')->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(20);

        return view('orders.index', compact('orders', 'status'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'product_name'  => 'required|string|max:255',
            'order_date'    => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'total_price'   => 'required|numeric|min:0',
            'advance'       => 'nullable|numeric|min:0',
            'note'          => 'nullable|string',
        ]);

        $data['order_no'] = Order::generateOrderNo();
        $data['status']   = 'pending';
        $advance          = $data['advance'] ?? 0;
        unset($data['advance']);

        $order = Order::create($data);

        if ($advance > 0) {
            OrderPayment::create([
                'order_id' => $order->id,
                'date'     => $data['order_date'],
                'amount'   => $advance,
                'note'     => 'অর্ডারের অগ্রিম',
            ]);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'অর্ডার তৈরি হয়েছে: ' . $order->order_no);
    }

    public function show(Order $order)
    {
        $order->load('customer', 'payments');

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::orderBy('name')->get();

        return view('orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'product_name'  => 'required|string|max:255',
            'delivery_date' => 'nullable|date',
            'total_price'   => 'required|numeric|min:0',
            'status'        => 'required|in:pending,making,delivered',
            'note'          => 'nullable|string',
        ]);

        $order->update($data);

        return back()->with('success', 'অর্ডার আপডেট হয়েছে।');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'অর্ডার মুছে ফেলা হয়েছে।');
    }

    public function addPayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date',
            'note'   => 'nullable|string',
        ]);

        $data['order_id'] = $order->id;

        OrderPayment::create($data);

        return back()->with('success', '৳' . number_format($data['amount'], 0) . ' পেমেন্ট যোগ হয়েছে।');
    }
}