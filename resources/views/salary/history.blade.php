@extends('layouts.app')

@section('title', $employee->name . ' - বেতন ইতিহাস')
@section('page-title', $employee->name . ' - বেতন ইতিহাস')

@section('content')

<div class="flex justify-between items-center mb-4">
    <div></div>
    <a href="{{ route('salary.index') }}" class="btn btn-outline">← বেতন তালিকায় ফিরুন</a>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px">

    <div class="card">
        <div class="card-header">
            <span class="card-title">বেতন পরিশোধের ইতিহাস</span>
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
                    @forelse($transactions as $tx)
                    <tr>
                        <td class="text-muted">{{ $tx->date->format('d/m/Y') }}</td>
                        <td class="text-right font-medium text-success">
                            ৳{{ number_format($tx->amount, 0) }}
                        </td>
                        <td class="text-muted">{{ $tx->note ?? '—' }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('salary.edit-transaction', $tx) }}"
                                    class="btn btn-outline btn-sm">এডিট</a>
                                <form method="POST"
                                    action="{{ route('salary.delete-transaction', $tx) }}"
                                    onsubmit="return confirm('এই বেতন এন্ট্রি মুছবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline btn-sm"
                                        style="color:var(--danger);border-color:var(--danger)">
                                        মুছুন
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted" style="padding:20px">
                            কোনো বেতন পরিশোধ হয়নি
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($transactions->count())
                <tfoot>
                    <tr style="background:var(--gray-50)">
                        <td class="font-medium" style="padding:10px 14px">মোট</td>
                        <td class="text-right font-medium text-success" style="padding:10px 14px">
                            ৳{{ number_format($transactions->sum('amount'), 0) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    <div class="card" style="align-self:start">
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
                    <td class="text-muted" style="padding:6px 0">দৈনিক মজুরি</td>
                    <td class="font-medium" style="padding:6px 0">
                        ৳{{ number_format($employee->daily_wage, 0) }}
                    </td>
                </tr>
                <tr>
                    <td class="text-muted" style="padding:6px 0">মোট বেতন</td>
                    <td class="font-medium text-success" style="padding:6px 0">
                        ৳{{ number_format($transactions->sum('amount'), 0) }}
                    </td>
                </tr>
            </table>
            <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px">
                <a href="{{ route('employees.show', $employee) }}"
                    class="btn btn-outline btn-sm" style="justify-content:center">
                    লেজার দেখুন
                </a>
                <a href="{{ route('salary.index') }}"
                    class="btn btn-primary btn-sm" style="justify-content:center">
                    বেতন পরিশোধ করুন
                </a>
            </div>
        </div>
    </div>

</div>

@endsection