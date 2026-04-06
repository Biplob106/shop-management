@extends('layouts.app')

@section('title', 'ড্যাশবোর্ড')
@section('page-title', 'আজকের সারসংক্ষেপ')

@section('content')

<div class="stat-grid">
    <div class="stat-card success">
        <div class="stat-label">আজকের মোট আয়</div>
        <div class="stat-value">৳{{ number_format($todayIncome, 0) }}</div>
        <div class="stat-sub">বিক্রয় + অর্ডার পেমেন্ট</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">আজকের মোট খরচ</div>
        <div class="stat-value">৳{{ number_format($todayExpense, 0) }}</div>
        <div class="stat-sub">বেতন + দোকান খরচ</div>
    </div>
    <div class="stat-card {{ $todayProfit >= 0 ? 'success' : 'danger' }}">
        <div class="stat-label">নিট লাভ / ক্ষতি</div>
        <div class="stat-value">৳{{ number_format(abs($todayProfit), 0) }}</div>
        <div class="stat-sub">{{ $todayProfit >= 0 ? 'আজকের লাভ' : 'আজকের ক্ষতি' }}</div>
    </div>
    <div class="stat-card primary">
        <div class="stat-label">হাজির কর্মচারী</div>
        <div class="stat-value">{{ $presentCount }}/{{ $totalEmployees }}</div>
        <div class="stat-sub">{{ $totalEmployees - $presentCount }} জন অনুপস্থিত</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">চলতি অর্ডার</div>
        <div class="stat-value">{{ $pendingOrders }}</div>
        <div class="stat-sub">ডেলিভারি বাকি</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">মাসের মোট বিক্রয়</div>
        <div class="stat-value">৳{{ number_format($monthSales, 0) }}</div>
        <div class="stat-sub">{{ \Carbon\Carbon::now()->locale('bn')->isoFormat('MMMM') }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

    <div class="card">
        <div class="card-header">
            <span class="card-title">আজকের হাজিরা</span>
            <a href="{{ route('attendance.index') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>কর্মচারী</th>
                        <th>পদবি</th>
                        <th>ধরন</th>
                        <th class="text-right">মজুরি</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todayAttendance as $att)
                    <tr>
                        <td class="font-medium">{{ $att->employee->name }}</td>
                        <td class="text-muted">{{ $att->employee->role }}</td>
                        <td>
                            @if($att->work_type === 'full')
                                <span class="badge badge-success">পূর্ণ দিন</span>
                            @elseif($att->work_type === 'half')
                                <span class="badge badge-warning">অর্ধ দিন</span>
                            @else
                                <span class="badge badge-primary">রাত অর্ধ</span>
                            @endif
                        </td>
                        <td class="text-right font-medium text-success">৳{{ number_format($att->wage_amount, 0) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted" style="padding:20px">আজ কোনো হাজিরা নেই</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">সাম্প্রতিক অর্ডার</span>
            <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>অর্ডার নং</th>
                        <th>পণ্য</th>
                        <th>কাস্টমার</th>
                        <th>অবস্থা</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="text-primary font-medium">
                                {{ $order->order_no }}
                            </a>
                        </td>
                        <td>{{ Str::limit($order->product_name, 20) }}</td>
                        <td class="text-muted">{{ $order->customer->name }}</td>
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
                        <td colspan="4" class="text-center text-muted" style="padding:20px">কোনো অর্ডার নেই</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">কর্মচারী বকেয়া (শীর্ষ ১০)</span>
        <a href="{{ route('employees.due-list') }}" class="btn btn-outline btn-sm">পূর্ণ তালিকা</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>কর্মচারী</th>
                    <th>পদবি</th>
                    <th class="text-right">মোট মজুরি</th>
                    <th class="text-right">উত্তোলন</th>
                    <th class="text-right">বকেয়া পাওনা</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employeeDues as $emp)
                <tr>
                    <td class="font-medium">{{ $emp->name }}</td>
                    <td class="text-muted">{{ $emp->role }}</td>
                    <td class="text-right">৳{{ number_format($emp->total_wage, 0) }}</td>
                    <td class="text-right text-danger">৳{{ number_format($emp->total_credit, 0) }}</td>
                    <td class="text-right font-medium {{ $emp->due > 0 ? 'text-success' : 'text-muted' }}">
                        ৳{{ number_format($emp->due, 0) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted" style="padding:20px">কোনো বকেয়া নেই</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection