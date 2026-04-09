@extends('layouts.app')

@section('title', 'নতুন কাস্টমার')
@section('page-title', 'নতুন কাস্টমার তৈরি')

@section('content')

<div style="max-width:680px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">কাস্টমারের তথ্য</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">নাম *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name') }}" required
                        placeholder="কাস্টমারের নাম">
                    @error('name')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">ফোন</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="017XXXXXXXX">
                    @error('phone')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="address" class="form-control" rows="2"
                        placeholder="ঐচ্ছিক">{{ old('address') }}</textarea>
                    @error('address')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <textarea name="note" class="form-control" rows="2"
                        placeholder="ঐচ্ছিক">{{ old('note') }}</textarea>
                    @error('note')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">কাস্টমার তৈরি করুন</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
