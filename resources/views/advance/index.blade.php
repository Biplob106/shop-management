@extends('layouts.app')

@section('title', 'অগ্রিম / টিফিন')
@section('page-title', 'অগ্রিম / টিফিন এন্ট্রি')

@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">নতুন এন্ট্রি</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('advance.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">কর্মচারী *</label>
                    <select name="employee_id" class="form-control" required>
                        <option value="">-- কর্মচারী বেছে নিন --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ধরন *</label>
                    <select name="type" class="form-control" required>
                        <option value="advance">অগ্রিম</option>
                        <option value="tiffin">টিফিন</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">পরিমাণ (৳) *</label>
                    <input type="number" name="amount" class="form-control"
                        required min="1" placeholder="০">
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
                    এন্ট্রি সেভ করুন
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">সাম্প্রতিক এন্ট্রি</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>তারিখ</th>
                        <th>কর্মচারী</th>
                        <th>ধরন</th>
                        <th class="text-right">পরিমাণ</th>
                        <th>নোট</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                    <tr>
                        <td class="text-muted">{{ $tx->date->format('d/m/Y') }}</td>
                        <td class="font-medium">{{ $tx->employee->name }}</td>
                        <td>
                            @if($tx->type === 'advance')
                                <span class="badge badge-warning">অগ্রিম</span>
                            @else
                                <span class="badge badge-gray">টিফিন</span>
                            @endif
                        </td>
                        <td class="text-right font-medium text-danger">
                            ৳{{ number_format($tx->amount, 0) }}
                        </td>
                        <td class="text-muted">{{ $tx->note ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding:20px">
                            কোনো এন্ট্রি নেই
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:14px 18px;border-top:1px solid var(--gray-200)">
            {{ $transactions->links() }}
        </div>
    </div>

</div>

@endsection