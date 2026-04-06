@extends('layouts.app')

@section('title', 'কর্মচারী এডিট')
@section('page-title', 'কর্মচারী তথ্য আপডেট')

@section('content')

<div style="max-width:600px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ $employee->name }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('employees.update', $employee) }}">
                @csrf
                @method('PUT')

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">নাম *</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $employee->name) }}" required>
                        @error('name')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ফোন নম্বর</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $employee->phone) }}" placeholder="01XXXXXXXXX">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">পদবি *</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- পদবি বেছে নিন --</option>
                            <option value="carpenter"  {{ old('role', $employee->role) === 'carpenter'  ? 'selected' : '' }}>কারপেন্টার</option>
                            <option value="designer"   {{ old('role', $employee->role) === 'designer'   ? 'selected' : '' }}>ডিজাইনার</option>
                            <option value="varnish"    {{ old('role', $employee->role) === 'varnish'    ? 'selected' : '' }}>ভার্নিশ</option>
                            <option value="helper"     {{ old('role', $employee->role) === 'helper'     ? 'selected' : '' }}>হেল্পার</option>
                            <option value="polisher"   {{ old('role', $employee->role) === 'polisher'   ? 'selected' : '' }}>পলিশার</option>
                            <option value="iron_work"  {{ old('role', $employee->role) === 'iron_work'  ? 'selected' : '' }}>লোহার কাজ</option>
                        </select>
                        @error('role')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">দৈনিক মজুরি (৳) *</label>
                        <input type="number" name="daily_wage" class="form-control"
                            value="{{ old('daily_wage', $employee->daily_wage) }}" required min="0">
                        @error('daily_wage')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">যোগদানের তারিখ *</label>
                        <input type="date" name="join_date" class="form-control"
                            value="{{ old('join_date', $employee->join_date->format('Y-m-d')) }}" required>
                        @error('join_date')
                            <span style="color:var(--danger);font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">অবস্থা *</label>
                        <select name="status" class="form-control" required>
                            <option value="active"   {{ old('status', $employee->status) === 'active'   ? 'selected' : '' }}>সক্রিয়</option>
                            <option value="inactive" {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection