@extends('layouts.app')

@section('title', $order->order_no)
@section('page-title', 'অর্ডার - ' . $order->order_no)

@section('content')

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px">

    <div>
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title">অর্ডারের তথ্য</span>
                <div class="flex gap-2">
                    @if($order->status === 'pending')
                        <form method="POST" action="{{ route('orders.update', $order) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="product_name" value="{{ $order->product_name }}">
                            <input type="hidden" name="total_price" value="{{ $order->total_price }}">
                            <input type="hidden" name="status" value="making">
                            <button class="btn btn-primary btn-sm">তৈরি শুরু করুন</button>
                        </form>
                    @elseif($order->status === 'making')
                        <form method="POST" action="{{ route('orders.update', $order) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="product_name" value="{{ $order->product_name }}">
                            <input type="hidden" name="total_price" value="{{ $order->total_price }}">
                            <input type="hidden" name="status" value="delivered">
                            <button class="btn btn-success btn-sm">ডেলিভারি দিন</button>
                        </form>
                    @endif
                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline btn-sm">এডিট</a>
                </div>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <table style="font-size:13px">
                        <tr>
                            <td class="text-muted" style="padding:6px 0;width:120px">অর্ডার নং</td>
                            <td class="font-medium" style="padding:6px 0">{{ $order->order_no }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:6px 0">কাস্টমার</td>
                            <td style="padding:6px 0">
                                <a href="{{ route('customers.show', $order->customer) }}"
                                    class="text-primary">{{ $order->customer->name }}</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:6px 0">ফোন</td>
                            <td style="padding:6px 0">{{ $order->customer->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:6px 0">পণ্য</td>
                            <td class="font-medium" style="padding:6px 0">{{ $order->product_name }}</td>
                        </tr>
                    </table>
                    <table style="font-size:13px">
                        <tr>
                            <td class="text-muted" style="padding:6px 0;width:120px">অর্ডার তারিখ</td>
                            <td style="padding:6px 0">{{ $order->order_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:6px 0">ডেলিভারি তারিখ</td>
                            <td style="padding:6px 0">
                                {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : '—' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:6px 0">অবস্থা</td>
                            <td style="padding:6px 0">
                                @if($order->status === 'pending')
                                    <span class="badge badge-warning">অপেক্ষায়</span>
                                @elseif($order->status === 'making')
                                    <span class="badge badge-primary">তৈরি হচ্ছে</span>
                                @else
                                    <span class="badge badge-success">ডেলিভারি হয়েছে</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:6px 0">নোট</td>
                            <td style="padding:6px 0">{{ $order->note ?? '—' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">পেমেন্ট বিবরণ</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>তারিখ</th>
                            <th class="text-right">পরিমাণ</th>
                            <th>নোট</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->payments as $payment)
                        <tr>
                            <td class="text-muted">{{ $payment->date->format('d/m/Y') }}</td>
                            <td class="text-right font-medium text-success">
                                ৳{{ number_format($payment->amount, 0) }}
                            </td>
                            <td class="text-muted">{{ $payment->note ?? '—' }}</td>
                            <td>
                                <form method="POST"
                                    action="{{ route('order-payments.destroy', $payment) }}"
                                    onsubmit="return confirm('পেমেন্ট মুছবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline btn-sm"
                                        style="color:var(--danger);border-color:var(--danger)">
                                        মুছুন
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding:20px">
                                কোনো পেমেন্ট নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title">পেমেন্ট সারসংক্ষেপ</span>
            </div>
            <div class="card-body">
                <table style="width:100%;font-size:13px">
                    <tr>
                        <td class="text-muted" style="padding:6px 0">মোট দাম</td>
                        <td class="text-right font-medium" style="padding:6px 0">
                            ৳{{ number_format($order->total_price, 0) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:6px 0">মোট পেমেন্ট</td>
                        <td class="text-right font-medium text-success" style="padding:6px 0">
                            ৳{{ number_format($order->total_paid, 0) }}
                        </td>
                    </tr>
                    <tr style="border-top:1px solid var(--gray-200)">
                        <td class="font-medium" style="padding:8px 0">বাকি</td>
                        <td class="text-right font-medium {{ $order->remaining > 0 ? 'text-danger' : 'text-success' }}"
                            style="padding:8px 0;font-size:16px">
                            ৳{{ number_format($order->remaining, 0) }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        @if($order->remaining > 0)
        <div class="card">
            <div class="card-header">
                <span class="card-title">নতুন পেমেন্ট</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('orders.add-payment', $order) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">পরিমাণ (৳) *</label>
                        <input type="number" name="amount" class="form-control"
                            required min="1" value="{{ $order->remaining }}"
                            placeholder="০">
                    </div>
                    <div class="form-group">
                        <label class="form-label">তারিখ *</label>
                        <input type="date" name="date" class="form-control"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">নোট</label>
                        <input type="text" name="note" class="form-control" placeholder="ঐচ্ছিক">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%">
                        পেমেন্ট যোগ করুন
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

</div>

@endsection