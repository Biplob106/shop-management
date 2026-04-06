@extends('layouts.app')

@section('title', 'অর্ডার তালিকা')
@section('page-title', 'কাস্টম অর্ডার')

@section('content')

<div class="flex justify-between items-center mb-4">
    <div class="flex gap-2">
        <a href="{{ route('orders.index') }}"
            class="btn {{ $status === 'all' ? 'btn-primary' : 'btn-outline' }}">
            সব
        </a>
        <a href="{{ route('orders.index', ['status' => 'pending']) }}"
            class="btn {{ $status === 'pending' ? 'btn-primary' : 'btn-outline' }}">
            অপেক্ষায়
        </a>
        <a href="{{ route('orders.index', ['status' => 'making']) }}"
            class="btn {{ $status === 'making' ? 'btn-primary' : 'btn-outline' }}">
            তৈরি হচ্ছে
        </a>
        <a href="{{ route('orders.index', ['status' => 'delivered']) }}"
            class="btn {{ $status === 'delivered' ? 'btn-primary' : 'btn-outline' }}">
            ডেলিভারি
        </a>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ নতুন অর্ডার</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>অর্ডার নং</th>
                    <th>কাস্টমার</th>
                    <th>পণ্য</th>
                    <th>অর্ডার তারিখ</th>
                    <th>ডেলিভারি তারিখ</th>
                    <th class="text-right">মোট দাম</th>
                    <th class="text-right">পেমেন্ট</th>
                    <th class="text-right">বাকি</th>
                    <th>অবস্থা</th>
                    <th></th>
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
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ Str::limit($order->product_name, 20) }}</td>
                    <td class="text-muted">{{ $order->order_date->format('d/m/Y') }}</td>
                    <td class="text-muted">
                        {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : '—' }}
                    </td>
                    <td class="text-right">৳{{ number_format($order->total_price, 0) }}</td>
                    <td class="text-right text-success">
                        ৳{{ number_format($order->total_paid, 0) }}
                    </td>
                    <td class="text-right font-medium {{ $order->remaining > 0 ? 'text-danger' : 'text-muted' }}">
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
                    <td>
                        <a href="{{ route('orders.show', $order) }}"
                            class="btn btn-outline btn-sm">বিস্তারিত</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted" style="padding:20px">
                        কোনো অর্ডার নেই
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 18px;border-top:1px solid var(--gray-200)">
        {{ $orders->links() }}
    </div>
</div>

@endsection