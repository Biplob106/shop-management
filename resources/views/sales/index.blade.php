@extends('layouts.app')

@section('title', 'রেডি বিক্রয়')
@section('page-title', 'রেডি ফার্নিচার বিক্রয়')

@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">নতুন বিক্রয়</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('sales.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">কাস্টমার</label>
                    <select name="customer_id" class="form-control">
                        <option value="">-- কাস্টমার বেছে নিন (ঐচ্ছিক) --</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">পণ্যের নাম *</label>
                    <input type="text" name="product_name" class="form-control"
                        value="{{ old('product_name') }}" required
                        placeholder="যেমন: চেয়ার, টেবিল">
                    @error('product_name')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">পরিমাণ *</label>
                        <input type="number" name="qty" class="form-control"
                            value="{{ old('qty', 1) }}" required min="1"
                            id="qty" placeholder="১">
                    </div>
                    <div class="form-group">
                        <label class="form-label">দাম (৳) *</label>
                        <input type="number" name="price" class="form-control"
                            value="{{ old('price') }}" required min="0"
                            id="price" placeholder="০">
                    </div>
                </div>
                <div class="form-group" style="background:var(--gray-50);padding:12px;border-radius:8px">
                    <div class="flex justify-between">
                        <span class="text-muted">মোট:</span>
                        <span class="font-medium text-success" id="total">৳০</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">তারিখ *</label>
                    <input type="date" name="date" class="form-control"
                        value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <input type="text" name="note" class="form-control" placeholder="ঐচ্ছিক">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">
                    বিক্রয় সেভ করুন
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="stat-grid" style="grid-template-columns:repeat(2,1fr);margin-bottom:16px">
            <div class="stat-card success">
                <div class="stat-label">আজকের বিক্রয়</div>
                <div class="stat-value">৳{{ number_format($totalToday, 0) }}</div>
                <div class="stat-sub">আজকের মোট</div>
            </div>
            <div class="stat-card primary">
                <div class="stat-label">মোট এন্ট্রি</div>
                <div class="stat-value">{{ $sales->total() }}</div>
                <div class="stat-sub">সব বিক্রয়</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">বিক্রয় তালিকা</span>
                <form method="GET" class="flex gap-2 items-center">
                    <input type="date" name="date" class="form-control"
                        value="{{ request('date') }}"
                        onchange="this.form.submit()" style="width:auto">
                    @if(request('date'))
                    <a href="{{ route('sales.index') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
                    @endif
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>তারিখ</th>
                            <th>পণ্য</th>
                            <th>কাস্টমার</th>
                            <th class="text-right">পরিমাণ</th>
                            <th class="text-right">দাম</th>
                            <th class="text-right">মোট</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td class="text-muted">{{ $sale->date->format('d/m/Y') }}</td>
                            <td class="font-medium">{{ $sale->product_name }}</td>
                            <td class="text-muted">{{ $sale->customer?->name ?? '—' }}</td>
                            <td class="text-right">{{ $sale->qty }}</td>
                            <td class="text-right">৳{{ number_format($sale->price, 0) }}</td>
                            <td class="text-right font-medium text-success">
                                ৳{{ number_format($sale->total, 0) }}
                            </td>
                            <td>
                                <form method="POST"
                                    action="{{ route('sales.destroy', $sale) }}"
                                    onsubmit="return confirm('বিক্রয় মুছবেন?')">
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
                            <td colspan="7" class="text-center text-muted" style="padding:20px">
                                কোনো বিক্রয় নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="padding:14px 18px;border-top:1px solid var(--gray-200)">
                {{ $sales->links() }}
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function updateTotal() {
    const qty   = parseFloat(document.getElementById('qty').value) || 0;
    const price = parseFloat(document.getElementById('price').value) || 0;
    document.getElementById('total').textContent = '৳' + (qty * price).toLocaleString();
}
document.getElementById('qty').addEventListener('input', updateTotal);
document.getElementById('price').addEventListener('input', updateTotal);
</script>
@endpush

@endsection