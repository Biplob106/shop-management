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
                    <div style="position:relative;display:flex;align-items:center">
                        <select name="customer_id" class="form-control" required id="customer_select" style="padding-right:40px">
                            <option value="">-- কাস্টমার বেছে নিন --</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                                {{ $customer->phone ? '(' . $customer->phone . ')' : '' }}
                            </option>
                            @endforeach
                        </select>
                        <button type="button" onclick="toggleModal('customerModal')" class="btn btn-primary" style="position:absolute;right:4px;top:50%;transform:translateY(-50%);padding:6px 8px;border-radius:4px">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 4v8M4 8h8"/>
                            </svg>
                        </button>
                    </div>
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

function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.style.display = modal.style.display === 'flex' ? 'none' : 'flex';
}

async function createCustomer(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    try {
        const response = await fetch('{{ route("customers.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (result.success) {
            const select = document.getElementById('customer_select');
            const option = document.createElement('option');
            option.value = result.customer.id;
            option.text = result.customer.name + (result.customer.phone ? ' (' + result.customer.phone + ')' : '');
            option.selected = true;
            select.appendChild(option);

            toggleModal('customerModal');
            form.reset();

            alert('কাস্টমার যোগ হয়েছে!');
        } else {
            alert('ত্রুটি: ' + JSON.stringify(result.errors));
        }
    } catch (error) {
        alert('কাস্টমার যোগ করতে সমস্যা হচ্ছে');
        console.error(error);
    }
}
</script>

<div id="customerModal" class="modal" style="display:none">
    <div class="modal-content" style="max-width:500px">
        <div class="modal-header">
            <span class="modal-title">নতুন কাস্টমার</span>
            <button onclick="toggleModal('customerModal')" class="btn-close">&times;</button>
        </div>
        <form onsubmit="createCustomer(event)">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">নাম *</label>
                    <input type="text" name="name" class="form-control" required placeholder="কাস্টমারের নাম">
                </div>
                <div class="form-group">
                    <label class="form-label">ফোন</label>
                    <input type="text" name="phone" class="form-control" placeholder="017XXXXXXXX">
                </div>
                <div class="form-group">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="ঐচ্ছিক"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <textarea name="note" class="form-control" rows="2" placeholder="ঐচ্ছিক"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="toggleModal('customerModal')" class="btn btn-outline">বাতিল</button>
                <button type="submit" class="btn btn-primary">কাস্টমার তৈরি করুন</button>
            </div>
        </form>
    </div>
</div>

<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal-content {
    background: white;
    border-radius: 8px;
    width: 100%;
    max-width: 500px;
    max-height: 90vh;
    overflow: auto;
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 18px;
    border-bottom: 1px solid var(--gray-200);
}
.modal-title {
    font-size: 16px;
    font-weight: 600;
}
.btn-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: var(--gray-500);
}
.modal-body {
    padding: 18px;
}
.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 16px 18px;
    border-top: 1px solid var(--gray-200);
}
</style>
@endpush

@endsection