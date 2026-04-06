@extends('layouts.app')

@section('title', 'নতুন অর্ডার')
@section('page-title', 'নতুন অর্ডার তৈরি')

@section('content')

<div style="max-width:680px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">অর্ডারের তথ্য</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">কাস্টমার *</label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">-- কাস্টমার বেছে নিন --</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                            {{ $customer->phone ? '(' . $customer->phone . ')' : '' }}
                        </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">পণ্যের নাম *</label>
                    <input type="text" name="product_name" class="form-control"
                        value="{{ old('product_name') }}" required
                        placeholder="যেমন: আলমারি ৩ পাল্লা, ডাইনিং টেবিল সেট">
                    @error('product_name')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">অর্ডার তারিখ *</label>
                        <input type="date" name="order_date" class="form-control"
                            value="{{ old('order_date', date('Y-m-d')) }}" required>
                        @error('order_date')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ডেলিভারি তারিখ</label>
                        <input type="date" name="delivery_date" class="form-control"
                            value="{{ old('delivery_date') }}">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">মোট দাম (৳) *</label>
                        <input type="number" name="total_price" class="form-control"
                            value="{{ old('total_price') }}" required min="0"
                            placeholder="০" id="total_price">
                        @error('total_price')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">অগ্রিম পেমেন্ট (৳)</label>
                        <input type="number" name="advance" class="form-control"
                            value="{{ old('advance', 0) }}" min="0"
                            placeholder="০" id="advance">
                    </div>
                </div>

                <div class="form-group" style="background:var(--gray-50);padding:12px;border-radius:8px">
                    <div class="flex justify-between">
                        <span class="text-muted">বাকি টাকা:</span>
                        <span class="font-medium text-danger" id="remaining">৳০</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <textarea name="note" class="form-control" rows="2"
                        placeholder="ঐচ্ছিক">{{ old('note') }}</textarea>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">অর্ডার তৈরি করুন</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateRemaining() {
    const total   = parseFloat(document.getElementById('total_price').value) || 0;
    const advance = parseFloat(document.getElementById('advance').value) || 0;
    const remaining = total - advance;
    document.getElementById('remaining').textContent = '৳' + remaining.toLocaleString();
}

document.getElementById('total_price').addEventListener('input', updateRemaining);
document.getElementById('advance').addEventListener('input', updateRemaining);
</script>
@endpush

@endsection