@extends('layouts.app')

@section('title', 'দৈনিক রিপোর্ট')
@section('page-title', 'দৈনিক রিপোর্ট')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 style="font-size:16px;font-weight:500">
        {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
    </h2>
    <form method="GET" class="flex gap-2 items-center">
        <input type="date" name="date" class="form-control"
            value="{{ $date }}" style="width:auto">
        <button class="btn btn-outline">দেখুন</button>
        <a href="{{ route('reports.monthly') }}" class="btn btn-outline">মাসিক রিপোর্ট</a>
    </form>
</div>

<div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card success">
        <div class="stat-label">মোট আয়</div>
        <div class="stat-value">৳{{ number_format($totalIncome, 0) }}</div>
        <div class="stat-sub">বিক্রয় + অর্ডার পেমেন্ট</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">মোট খরচ</div>
        <div class="stat-value">৳{{ number_format($totalExpense, 0) }}</div>
        <div class="stat-sub">বেতন + দোকান খরচ</div>
    </div>
    <div class="stat-card {{ $profit >= 0 ? 'success' : 'danger' }}">
        <div class="stat-label">{{ $profit >= 0 ? 'নিট লাভ' : 'নিট ক্ষতি' }}</div>
        <div class="stat-value">৳{{ number_format(abs($profit), 0) }}</div>
        <div class="stat-sub">আয় বিয়োগ খরচ</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <div class="card">
        <div class="card-header">
            <span class="card-title">রেডি বিক্রয়</span>
            <span class="font-medium text-success">
                ৳{{ number_format($sales->sum('total'), 0) }}
            </span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>পণ্য</th>
                        <th class="text-right">পরিমাণ</th>
                        <th class="text-right">মোট</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td>{{ $sale->product_name }}</td>
                        <td class="text-right">{{ $sale->qty }}</td>
                        <td class="text-right font-medium text-success">
                            ৳{{ number_format($sale->total, 0) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted" style="padding:16px">
                            কোনো বিক্রয় নেই
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">অর্ডার পেমেন্ট</span>
            <span class="font-medium text-success">
                ৳{{ number_format($payments->sum('amount'), 0) }}
            </span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>অর্ডার</th>
                        <th>কাস্টমার</th>
                        <th class="text-right">পরিমাণ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                    <tr>
                        <td class="font-medium text-primary">
                            {{ $pay->order->order_no }}
                        </td>
                        <td>{{ $pay->order->customer->name }}</td>
                        <td class="text-right font-medium text-success">
                            ৳{{ number_format($pay->amount, 0) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted" style="padding:16px">
                            কোনো পেমেন্ট নেই
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">দোকান খরচ</span>
            <span class="font-medium text-danger">
                ৳{{ number_format($expenses->sum('amount'), 0) }}
            </span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ধরন</th>
                        <th>বিবরণ</th>
                        <th class="text-right">পরিমাণ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $exp)
                    <tr>
                        <td>
                            <span class="badge badge-gray">{{ $exp->category_bangla }}</span>
                        </td>
                        <td class="text-muted">{{ $exp->description ?? '—' }}</td>
                        <td class="text-right font-medium text-danger">
                            ৳{{ number_format($exp->amount, 0) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted" style="padding:16px">
                            কোনো খরচ নেই
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="stat-card danger" style="align-self:start">
        <div class="stat-label">বেতন পরিশোধ</div>
        <div class="stat-value">৳{{ number_format($salary, 0) }}</div>
        <div class="stat-sub">আজকের মোট বেতন</div>
    </div>

</div>

@endsection