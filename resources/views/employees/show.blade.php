@extends('layouts.app')

@section('title', $employee->name . ' - লেজার')
@section('page-title', $employee->name . ' - লেজার')

@section('content')

<div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card success">
        <div class="stat-label">মোট মজুরি (ডেবিট)</div>
        <div class="stat-value">৳{{ number_format($totalDebit, 0) }}</div>
        <div class="stat-sub">মোট পাওনা</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">মোট উত্তোলন (ক্রেডিট)</div>
        <div class="stat-value">৳{{ number_format($totalCredit, 0) }}</div>
        <div class="stat-sub">বেতন + অগ্রিম + টিফিন</div>
    </div>
    <div class="stat-card {{ $due > 0 ? 'success' : 'danger' }}">
        <div class="stat-label">বকেয়া পাওনা</div>
        <div class="stat-value">৳{{ number_format($due, 0) }}</div>
        <div class="stat-sub">ডেবিট - ক্রেডিট</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px">

    <div class="card">
        <div class="card-header">
            <span class="card-title">লেজার বিবরণী</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>তারিখ</th>
                        <th>ধরন</th>
                        <th class="text-right">ডেবিট (পাওনা)</th>
                        <th class="text-right">ক্রেডিট (উত্তোলন)</th>
                        <th>নোট</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ledger as $entry)
                    <tr>
                        <td class="text-muted">{{ $entry->date->format('d/m/Y') }}</td>
                        <td>
                            @if($entry->type === 'wage')
                                <span class="badge badge-success">মজুরি</span>
                            @elseif($entry->type === 'advance')
                                <span class="badge badge-warning">অগ্রিম</span>
                            @elseif($entry->type === 'tiffin')
                                <span class="badge badge-gray">টিফিন</span>
                            @elseif($entry->type === 'salary')
                                <span class="badge badge-primary">বেতন</span>
                            @else
                                <span class="badge badge-danger">অগ্রিম কর্তন</span>
                            @endif
                        </td>
                        <td class="text-right font-medium text-success">
                            {{ $entry->debit > 0 ? '৳' . number_format($entry->debit, 0) : '—' }}
                        </td>
                        <td class="text-right font-medium text-danger">
                            {{ $entry->credit > 0 ? '৳' . number_format($entry->credit, 0) : '—' }}
                        </td>
                        <td class="text-muted">{{ $entry->note ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding:20px">কোনো এন্ট্রি নেই</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <span class="card-title">কর্মচারীর তথ্য</span>
            </div>
            <div class="card-body">
                <table style="width:100%;font-size:13px">
                    <tr>
                        <td class="text-muted" style="padding:6px 0">নাম</td>
                        <td class="font-medium" style="padding:6px 0">{{ $employee->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:6px 0">পদবি</td>
                        <td style="padding:6px 0">{{ $employee->role_bangla }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:6px 0">ফোন</td>
                        <td style="padding:6px 0">{{ $employee->phone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:6px 0">দৈনিক মজুরি</td>
                        <td class="font-medium" style="padding:6px 0">৳{{ number_format($employee->daily_wage, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:6px 0">যোগদান</td>
                        <td style="padding:6px 0">{{ $employee->join_date->format('d/m/Y') }}</td>
                    </tr>
                </table>
                <div style="margin-top:12px">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline btn-sm" style="width:100%;justify-content:center">এডিট করুন</a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">দ্রুত লিংক</span>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
                <a href="{{ route('attendance.index') }}" class="btn btn-outline btn-sm">হাজিরা এন্ট্রি</a>
                <a href="{{ route('advance.index') }}" class="btn btn-outline btn-sm">অগ্রিম / টিফিন</a>
                <a href="{{ route('salary.index') }}" class="btn btn-outline btn-sm">বেতন পরিশোধ</a>
            </div>
        </div>
    </div>

</div>

@endsection