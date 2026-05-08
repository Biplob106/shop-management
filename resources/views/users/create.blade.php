@extends('layouts.app')

@section('title', 'নতুন ব্যবহারকারী')
@section('page-title', 'নতুন ব্যবহারকারী তৈরি')

@section('content')
<div style="max-width:520px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">ব্যবহারকারীর তথ্য</span>
            <a href="{{ route('users.index') }}" class="btn btn-outline btn-sm">← ফিরে যান</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">নাম</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                    @error('name') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    @error('email') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ভূমিকা</label>
                    <select name="role" class="form-control">
                        <option value="">-- নির্বাচন করুন --</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>অ্যাডমিন</option>
                        <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>ম্যানেজার</option>
                    </select>
                    @error('role') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">পাসওয়ার্ড</label>
                    <input type="password" name="password" class="form-control">
                    @error('password') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">তৈরি করুন</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
