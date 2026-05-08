@extends('layouts.app')

@section('title', 'ব্যবহারকারী সম্পাদনা')
@section('page-title', 'ব্যবহারকারী সম্পাদনা')

@section('content')
<div style="max-width:520px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ $user->name }}</span>
            <a href="{{ route('users.index') }}" class="btn btn-outline btn-sm">← ফিরে যান</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">নাম</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                    @error('name') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                    @error('email') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ভূমিকা</label>
                    <select name="role" class="form-control">
                        <option value="admin"   {{ old('role', $user->role) === 'admin'   ? 'selected' : '' }}>অ্যাডমিন</option>
                        <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>ম্যানেজার</option>
                    </select>
                    @error('role') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>সক্রিয়</option>
                        <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">নতুন পাসওয়ার্ড <span style="color:#9ca3af;font-weight:400">(ফাঁকা রাখলে পরিবর্তন হবে না)</span></label>
                    <input type="password" name="password" class="form-control">
                    @error('password') <div style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
