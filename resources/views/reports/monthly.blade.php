@extends('layouts.app')

@section('title', 'মাসিক রিপোর্ট')
@section('page-title', 'মাসিক রিপোর্ট')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 style="font-size:16px;font-weight:500">
        {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}
    </h2>
    <form method="GET" class="flex gap-2 items-center">
        <input type="month" name="month" class="form-control"
            value="{{ $month }}" style="width:auto">
        <button class="btn btn-outline">দেখুন</button>
        <a href="{{ route('reports.daily') }}" class="btn btn-outline">দৈনিক রিপোর্ট</a>
    </form>
</div>

<div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card success">
        <div class="stat-label">মাসের মোট আয়</div>
        <div class="stat-value">৳{{ number_format($dailyData->sum('income'), 0) }}</div>
        <div class="stat-sub">বিক্রয় + অর্ডার পেমেন্ট</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">মাসের মোট খরচ</div>
        <div class="stat-value">৳{{ number_format($dailyData->sum('expense'), 0) }}</div>
        <div class="stat-sub">বেতন + দোকান খরচ</div>
    </div>
    <div class="stat-card {{ $dailyData->sum('profit') >= 0 ? 'success' : 'danger' }}">
        <div class="stat-label">মাসের নিট লাভ</div>
        <div class="stat-value">৳{{ number_format(abs($dailyData->sum('profit')), 0) }}</div>
        <div class="stat-sub">আয় বিয়োগ খরচ</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">দৈনিক বিবরণ</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th class="text-right">আয়</th>
                    <th class="text-right">খরচ</th>
                    <th class="text-right">লাভ / ক্ষতি</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyData as $day)
                @if($day['income'] > 0 || $day['expense'] > 0)
                <tr>
                    <td class="font-medium">
                        {{ $day['date']->format('d/m/Y') }}
                        <span class="text-muted" style="font-size:12px">
                            {{ $day['date']->locale('bn')->isoFormat('dddd') }}
                        </span>
                    </td>
                    <td class="text-right text-success font-medium">
                        {{ $day['income'] > 0 ? '৳' . number_format($day['income'], 0) : '—' }}
                    </td>
                    <td class="text-right text-danger font-medium">
                        {{ $day['expense'] > 0 ? '৳' . number_format($day['expense'], 0) : '—' }}
                    </td>
                    <td class="text-right font-medium {{ $day['profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                        ৳{{ number_format(abs($day['profit']), 0) }}
                        {{ $day['profit'] < 0 ? '(ক্ষতি)' : '' }}
                    </td>
                    <td>
                        <a href="{{ route('reports.daily', ['date' => $day['date']->format('Y-m-d')]) }}"
                            class="btn btn-outline btn-sm">
                            বিস্তারিত
                        </a>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:var(--gray-50)">
                    <td class="font-medium" style="padding:10px 14px">মোট</td>
                    <td class="text-right font-medium text-success" style="padding:10px 14px">
                        ৳{{ number_format($dailyData->sum('income'), 0) }}
                    </td>
                    <td class="text-right font-medium text-danger" style="padding:10px 14px">
                        ৳{{ number_format($dailyData->sum('expense'), 0) }}
                    </td>
                    <td class="text-right font-medium {{ $dailyData->sum('profit') >= 0 ? 'text-success' : 'text-danger' }}"
                        style="padding:10px 14px">
                        ৳{{ number_format(abs($dailyData->sum('profit')), 0) }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection