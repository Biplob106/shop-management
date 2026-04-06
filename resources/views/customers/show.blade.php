@extends('layouts.app')

@section('title', $customer->name)
@section('page-title', $customer->name . ' - বিস্তারিত')

@section('content')

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px">

    <div>
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title">অর্ডার তালিকা</span>
                <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">+ নতুন অর্ডার</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>অর্ডার নং</th>
                            <th>পণ্য</th>
                            <th>অর্ডার তারিখ</th>
                            <th>ডেলিভারি তারিখ</th>
                            <th class="text-right">মোট দাম</th>
                            <th class="text-right">পেমেন্ট</th>
                            <th class="text-right">বাকি</th>
                            <th>অবস্থা</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}"
                                    class="text-primary font-medium">
                                    {{ $order->order_no }}
                                </a>
                            </td>
                            <td>{{ Str::limit($order->product_name, 20) }}</td>
                            <td class="text-muted">{{ $order->order_date->format('d/m/Y') }}</td>
                            <td class="text-muted">
                                {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : '—' }}
                            </td>
                            <td class="text-right">৳{{ number_format($order->total_price, 0) }}</td>
                            <td class="text-right text-success">
                                ৳{{ number_format($order->total_paid, 0) }}
                            </td>
                            <td class="text-right {{ $order->remaining > 0 ? 'text-danger' : 'text-muted' }} font-medium">
                                ৳{{ number_format($order->remaining, 0) }}
                            </td>
                            <td>
                                @if($order->status === 'pending')
                                    <span class="badge badge-warning">অপেক্ষায়</span>
                                @elseif($order->status === 'making')
                                    <span class="badge badge-primary">তৈরি হচ্ছে</span>
                                @else
                                    <span class="badge badge-success">ডেলিভারি</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted" style="padding:20px">
                                কোনো অর্ডার নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">রেডি বিক্রয়</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>তারিখ</th>
                            <th>পণ্য</th>
                            <th class="text-right">পরিমাণ</th>
                            <th class="text-right">দাম</th>
                            <th class="text-right">মোট</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td class="text-muted">{{ $sale->date->format('d/m/Y') }}</td>
                            <td>{{ $sale->product_name }}</td>
                            <td class="text-right">{{ $sale->qty }}</td>
                            <td class="text-right">৳{{ number_format($sale->price, 0) }}</td>
                            <td class="text-right font-medium text-success">
                                ৳{{ number_format($sale->total, 0) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted" style="padding:20px">
                                কোনো বিক্রয় নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">কাস্টমারের তথ্য</span>
        </div>
        <div class="card-body">
            <table style="width:100%;font-size:13px">
                <tr>
                    <td class="text-muted" style="padding:6px 0">নাম</td>
                    <td class="font-medium" style="padding:6px 0">{{ $customer->name }}</td>
                </tr>
                <tr>
                    <td class="text-muted" style="padding:6px 0">ফোন</td>
                    <td style="padding:6px 0">{{ $customer->phone ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted" style="padding:6px 0">ঠিকানা</td>
                    <td style="padding:6px 0">{{ $customer->address ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted" style="padding:6px 0">মোট অর্ডার</td>
                    <td class="font-medium" style="padding:6px 0">{{ $orders->count() }}</td>
                </tr>
                <tr>
                    <td class="text-muted" style="padding:6px 0">মোট ব্যবসা</td>
                    <td class="font-medium text-success" style="padding:6px 0">
                        ৳{{ number_format($orders->sum('total_price'), 0) }}
                    </td>
                </tr>
                <tr>
                    <td class="text-muted" style="padding:6px 0">মোট বাকি</td>
                    <td class="font-medium text-danger" style="padding:6px 0">
                        ৳{{ number_format($orders->sum(fn($o) => $o->remaining), 0) }}
                    </td>
                </tr>
            </table>
            <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px">
                <a href="{{ route('customers.edit', $customer) }}"
                    class="btn btn-outline btn-sm" style="justify-content:center">
                    তথ্য এডিট করুন
                </a>
                <a href="{{ route('orders.create') }}"
                    class="btn btn-primary btn-sm" style="justify-content:center">
                    নতুন অর্ডার দিন
                </a>
            </div>
        </div>
    </div>

</div>

@endsection