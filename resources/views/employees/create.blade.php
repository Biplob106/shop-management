@extends('layouts.app')

@section('title', 'নতুন কর্মচারী')
@section('page-title', 'নতুন কর্মচারী যোগ করুন')

@section('content')

<div style="max-width:600px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">কর্মচারীর তথ্য</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('employees.store') }}">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">নাম *</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name') }}" required placeholder="কর্মচারীর নাম">
                        @error('name')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ফোন নম্বর</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">পদবি *</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- পদবি বেছে নিন --</option>
                            <option value="carpenter"  {{ old('role') === 'carpenter'  ? 'selected' : '' }}>কারপেন্টার</option>
                            <option value="designer"   {{ old('role') === 'designer'   ? 'selected' : '' }}>ডিজাইনার</option>
                            <option value="varnish"    {{ old('role') === 'varnish'    ? 'selected' : '' }}>ভার্নিশ</option>
                            <option value="helper"     {{ old('role') === 'helper'     ? 'selected' : '' }}>হেল্পার</option>
                            <option value="polisher"   {{ old('role') === 'polisher'   ? 'selected' : '' }}>পলিশার</option>
                            <option value="iron_work"  {{ old('role') === 'iron_work'  ? 'selected' : '' }}>লোহার কাজ</option>
                        </select>
                        @error('role')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">দৈনিক মজুরি (৳) *</label>
                        <input type="number" name="daily_wage" class="form-control"
                            value="{{ old('daily_wage') }}" required placeholder="০" min="0">
                        @error('daily_wage')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">যোগদানের তারিখ *</label>
                    <input type="date" name="join_date" class="form-control"
                        value="{{ old('join_date', date('Y-m-d')) }}" required>
                    @error('join_date')
                        <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">সেভ করুন</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection