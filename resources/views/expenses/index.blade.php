@extends('layouts.app')

@section('title', 'দোকান খরচ')
@section('page-title', 'দোকান খরচ')

@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">নতুন খরচ</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('expenses.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">তারিখ *</label>
                    <input type="date" name="date" class="form-control"
                        value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">ধরন *</label>
                    <select name="category" class="form-control" required>
                        <option value="">-- ধরন বেছে নিন --</option>
                        <option value="wood"      {{ old('category') === 'wood'      ? 'selected' : '' }}>কাঠ</option>
                        <option value="paint"     {{ old('category') === 'paint'     ? 'selected' : '' }}>রং</option>
                        <option value="iron"      {{ old('category') === 'iron'      ? 'selected' : '' }}>লোহা</option>
                        <option value="transport" {{ old('category') === 'transport' ? 'selected' : '' }}>পরিবহন</option>
                        <option value="other"     {{ old('category') === 'other'     ? 'selected' : '' }}>অন্যান্য</option>
                    </select>
                    @error('category')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">পরিমাণ (৳) *</label>
                    <input type="number" name="amount" class="form-control"
                        value="{{ old('amount') }}" required min="1" placeholder="০">
                    @error('amount')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">বিবরণ</label>
                    <textarea name="description" class="form-control" rows="2"
                        placeholder="ঐচ্ছিক">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">
                    সেভ করুন
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="flex justify-between items-center mb-4">
            <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:0;flex:1;margin-right:16px">
                <div class="stat-card danger">
                    <div class="stat-label">মাসের মোট খরচ</div>
                    <div class="stat-value">৳{{ number_format($total, 0) }}</div>
                </div>
                @foreach($categoryTotals as $cat => $amount)
                <div class="stat-card">
                    <div class="stat-label">
                        @if($cat === 'wood') কাঠ
                        @elseif($cat === 'paint') রং
                        @elseif($cat === 'iron') লোহা
                        @elseif($cat === 'transport') পরিবহন
                        @else অন্যান্য
                        @endif
                    </div>
                    <div class="stat-value" style="font-size:18px">৳{{ number_format($amount, 0) }}</div>
                </div>
                @endforeach
            </div>
            <form method="GET">
                <input type="month" name="month" class="form-control"
                    value="{{ $month }}" onchange="this.form.submit()" style="width:auto">
            </form>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>তারিখ</th>
                            <th>ধরন</th>
                            <th>বিবরণ</th>
                            <th class="text-right">পরিমাণ</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr>
                            <td class="text-muted">{{ $expense->date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-gray">{{ $expense->category_bangla }}</span>
                            </td>
                            <td class="text-muted">{{ $expense->description ?? '—' }}</td>
                            <td class="text-right font-medium text-danger">
                                ৳{{ number_format($expense->amount, 0) }}
                            </td>
                            <td>
                                <form method="POST"
                                    action="{{ route('expenses.destroy', $expense) }}"
                                    onsubmit="return confirm('খরচ মুছবেন?')">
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
                            <td colspan="5" class="text-center text-muted" style="padding:20px">
                                কোনো খরচ নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($expenses->count())
                    <tfoot>
                        <tr style="background:var(--gray-50)">
                            <td colspan="3" class="font-medium" style="padding:10px 14px">মোট</td>
                            <td class="text-right font-medium text-danger" style="padding:10px 14px">
                                ৳{{ number_format($total, 0) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>

@endsection