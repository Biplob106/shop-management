@extends('layouts.app')

@section('title', 'বকেয়া তালিকা')
@section('page-title', 'কর্মচারী বকেয়া তালিকা')

@section('content')

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>নাম</th>
                    <th>পদবি</th>
                    <th class="text-right">বকেয়া পাওনা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>
                    <td class="font-medium">{{ $emp->name }}</td>
                    <td class="text-muted">{{ $emp->role_bangla }}</td>
                    <td class="text-right font-medium text-success">
                        ৳{{ number_format($emp->due, 0) }}
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('employees.show', $emp) }}" class="btn btn-outline btn-sm">লেজার</a>
                            @if($emp->due > 0)
                            <a href="{{ route('salary.index') }}" class="btn btn-primary btn-sm">বেতন দিন</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted" style="padding:20px">
                        কোনো বকেয়া নেই
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($employees->count())
            <tfoot>
                <tr style="background:var(--gray-50)">
                    <td colspan="3" class="font-medium" style="padding:10px 14px">মোট বকেয়া</td>
                    <td class="text-right font-medium text-success" style="padding:10px 14px">
                        ৳{{ number_format($employees->sum('due'), 0) }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

@endsection