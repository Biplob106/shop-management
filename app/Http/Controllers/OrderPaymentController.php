<?php

namespace App\Http\Controllers;

use App\Models\OrderPayment;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderPaymentController extends Controller
{
    public function store(Request $request, Order $order)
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

    public function destroy(OrderPayment $orderPayment)
    {
        $orderPayment->delete();

        return back()->with('success', 'পেমেন্ট মুছে ফেলা হয়েছে।');
    }
}
