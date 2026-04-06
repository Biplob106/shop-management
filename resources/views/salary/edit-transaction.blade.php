@extends('layouts.app')

@section('title', 'বেতন এডিট')
@section('page-title', 'বেতন এন্ট্রি এডিট')

@section('content')

<div style="max-width:500px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ $employee->name }} - বেতন এডিট</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('salary.update-transaction', $employeeTransaction) }}">
                @csrf
                @method('PUT')

                <div class="form-group" style="background:var(--gray-50);padding:12px;border-radius:8px;margin-bottom:16px">
                    <table style="width:100%;font-size:13px">
                        <tr>
                            <td class="text-muted" style="padding:4px 0">কর্মচারী</td>
                            <td class="font-medium" style="padding:4px 0">{{ $employee->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="padding:4px 0">পদবি</td>
                            <td style="padding:4px 0">{{ $employee->role_bangla }}</td>
                        </tr>
                    </table>
                </div>

                <div class="form-group">
                    <label class="form-label">পরিমাণ (৳) *</label>
                    <input type="number" name="amount" class="form-control"
                        value="{{ old('amount', $employeeTransaction->amount) }}"
                        required min="1" placeholder="০">
                    @error('amount')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">তারিখ *</label>
                    <input type="date" name="date" class="form-control"
                        value="{{ old('date', $employeeTransaction->date->format('Y-m-d')) }}"
                        required>
                    @error('date')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <input type="text" name="note" class="form-control"
                        value="{{ old('note', $employeeTransaction->note) }}"
                        placeholder="ঐচ্ছিক">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                    <a href="{{ route('salary.history', $employee) }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection