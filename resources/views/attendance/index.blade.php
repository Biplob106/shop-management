@extends('layouts.app')

@section('title', 'হাজিরা')
@section('page-title', 'হাজিরা এন্ট্রি')

@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    <div class="card" style="align-self:start">
        <div class="card-header">
            <span class="card-title">নতুন হাজিরা</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('attendance.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">কর্মচারী *</label>
                    <select name="employee_id" class="form-control" required>
                        <option value="">-- কর্মচারী বেছে নিন --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">
                            {{ $emp->name }} (৳{{ number_format($emp->daily_wage, 0) }}/দিন)
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">তারিখ *</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}" required>
                </div>

                {{-- শিফট --}}
                <div class="form-group">
                    <label class="form-label">শিফট বেছে নিন *</label>
                    <div style="display:flex;flex-direction:column;gap:10px;padding:12px;background:var(--gray-50);border-radius:8px;border:1px solid var(--gray-200)">
                        <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
                            <div style="display:flex;align-items:center;gap:8px">
                                <input type="checkbox" name="day_shift" value="1" style="width:16px;height:16px;cursor:pointer">
                                <span style="font-size:14px">দিন শিফট</span>
                            </div>
                            <span class="badge badge-success">পূর্ণ মজুরি</span>
                        </label>
                        <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
                            <div style="display:flex;align-items:center;gap:8px">
                                <input type="checkbox" name="night_shift" value="1" style="width:16px;height:16px;cursor:pointer">
                                <span style="font-size:14px">রাত শিফট</span>
                            </div>
                            <span class="badge badge-warning">অর্ধেক মজুরি</span>
                        </label>
                        <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
                            <div style="display:flex;align-items:center;gap:8px">
                                <input type="checkbox" name="half_day" value="1" style="width:16px;height:16px;cursor:pointer">
                                <span style="font-size:14px">অর্ধ দিন</span>
                            </div>
                            <span class="badge badge-gray">অর্ধেক মজুরি</span>
                        </label>
                        <div style="border-top:1px solid var(--gray-200);padding-top:8px;font-size:12px;color:var(--gray-500)">
                            দিন + রাত একসাথে বেছে নিলে = দেড় গুণ মজুরি
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">নোট</label>
                    <input type="text" name="note" class="form-control" placeholder="ঐচ্ছিক">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">
                    হাজিরা সেভ করুন
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 style="font-size:15px;font-weight:500">
                {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} এর হাজিরা
            </h3>
            <form method="GET">
                <input type="date" name="date" class="form-control"
                    value="{{ $date }}" onchange="this.form.submit()" style="width:auto">
            </form>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title">উপস্থিত ({{ $attendance->count() }} জন)</span>
                <span class="font-medium text-success">
                    মোট: ৳{{ number_format($attendance->sum('wage_amount'), 0) }}
                </span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>কর্মচারী</th>
                            <th>পদবি</th>
                            <th>শিফট</th>
                            <th class="text-right">মজুরি</th>
                            <th>নোট</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendance as $att)
                        <tr>
                            <td class="font-medium">{{ $att->employee->name }}</td>
                            <td class="text-muted">{{ $att->employee->role_bangla }}</td>
                            <td>{!! $att->shift_badge !!}</td>
                            <td class="text-right font-medium text-success">
                                ৳{{ number_format($att->wage_amount, 0) }}
                            </td>
                            <td class="text-muted">{{ $att->note ?? '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('attendance.destroy', $att) }}"
                                    onsubmit="return confirm('হাজিরা মুছবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline btn-sm"
                                        style="color:var(--danger);border-color:var(--danger)">
                                        মুছুন
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding:20px">
                                আজ কোনো হাজিরা নেই
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($absentEmployees->count())
        <div class="card">
            <div class="card-header">
                <span class="card-title" style="color:var(--danger)">
                    অনুপস্থিত ({{ $absentEmployees->count() }} জন)
                </span>
            </div>
            <div class="card-body" style="display:flex;flex-wrap:wrap;gap:8px">
                @foreach($absentEmployees as $emp)
                <span class="badge badge-gray">{{ $emp->name }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>

</div>

@endsection