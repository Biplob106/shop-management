@extends('layouts.app')

@section('title', 'কাস্টমার')
@section('page-title', 'কাস্টমার তালিকা')

@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">নতুন কাস্টমার</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">নাম *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name') }}" required placeholder="কাস্টমারের নাম">
                    @error('name')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ফোন নম্বর</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
                </div>
                <div class="form-group">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="address" class="form-control" rows="2"
                        placeholder="ঐচ্ছিক">{{ old('address') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <input type="text" name="note" class="form-control" placeholder="ঐচ্ছিক">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">
                    সেভ করুন
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">সকল কাস্টমার</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>নাম</th>
                        <th>ফোন</th>
                        <th>ঠিকানা</th>
                        <th class="text-right">অর্ডার</th>
                        <th class="text-right">মোট ব্যবসা</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td class="font-medium">{{ $customer->name }}</td>
                        <td class="text-muted">{{ $customer->phone ?? '—' }}</td>
                        <td class="text-muted">{{ Str::limit($customer->address, 25) ?? '—' }}</td>
                        <td class="text-right">{{ $customer->orders_count }}</td>
                        <td class="text-right font-medium text-success">
                            ৳{{ number_format($customer->total_business ?? 0, 0) }}
                        </td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('customers.show', $customer) }}"
                                    class="btn btn-outline btn-sm">বিস্তারিত</a>
                                <a href="{{ route('customers.edit', $customer) }}"
                                    class="btn btn-outline btn-sm">এডিট</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding:20px">
                            কোনো কাস্টমার নেই
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:14px 18px;border-top:1px solid var(--gray-200)">
            {{ $customers->links() }}
        </div>
    </div>

</div>

@endsection