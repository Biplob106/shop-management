@extends('layouts.app')

@section('title', 'কর্মচারী লেজার')
@section('page-title', 'কর্মচারী লেজার')

@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">কর্মচারী বেছে নিন</span>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="form-group">
                    <label class="form-label">কর্মচারী *</label>
                    <select name="employee_id" class="form-control"
                        onchange="this.form.submit()">
                        <option value="">-- কর্মচারী বেছে নিন --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}"
                            {{ $employee_id == $emp->id ? 'selected' : '' }}>
                            {{ $emp->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </form>

            @if($employee)
            <div style="border-top:1px solid var(--gray-200);padding-top:16px;margin-top:8px">
                <table style="width:100%;font-size:13px">
                    <tr>
                        <td class="text-muted" style="padding:5px 0">নাম</td>
                        <td class="font-medium" style="padding:5px 0">{{ $employee->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:5px 0">পদবি</td>
                        <td style="padding:5px 0">{{ $employee->role_bangla }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="padding:5px 0">দৈনিক মজুরি</td>
                        <td class="font-medium" style="padding:5px 0">
                            ৳{{ number_format($employee->daily_wage, 0) }}
                        </td>
                    </tr>
                </table>
            </div>
            @endif
        </div>
    </div>

    <div>
        @if($employee)

        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:16px">
            <div class="stat-card success">
                <div class="stat-label">মোট মজুরি (ডেবিট)</div>
                <div class="stat-value">৳{{ number_format($totalDebit, 0) }}</div>
            </div>
            <div class="stat-card danger">
                <div class="stat-label">মোট উত্তোলন (ক্রেডিট)</div>
                <div class="stat-value">৳{{ number_format($totalCredit, 0) }}</div>
            </div>
            <div class="stat-card {{ $due > 0 ? 'success' : 'danger' }}">
                <div class="stat-label">বকেয়া পাওনা</div>
                <div class="stat-value">৳{{ number_format($due, 0) }}</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">{{ $employee->name }} - লেজার বিবরণী</span>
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
                            <th></th>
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
                            <td>
                                <form method="POST"
                                    action="{{ route('employee-ledger.destroy', $entry) }}"
                                    onsubmit="return confirm('এন্ট্রি মুছবেন?')">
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
                            <td colspan="6" class="text-center text-muted" style="padding:20px">
                                কোনো এন্ট্রি নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @else
        <div class="card">
            <div class="card-body text-center text-muted" style="padding:40px">
                বাম দিক থেকে কর্মচারী বেছে নিন
            </div>
        </div>
        @endif
    </div>

</div>

@endsection