@extends('layouts.app')

@section('title', 'কর্মচারী তালিকা')
@section('page-title', 'কর্মচারী তালিকা')

@section('content')

<div class="flex justify-between items-center mb-4">
    <div></div>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">+ নতুন কর্মচারী</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>নাম</th>
                    <th>ফোন</th>
                    <th>পদবি</th>
                    <th class="text-right">দৈনিক মজুরি</th>
                    <th class="text-right">বকেয়া</th>
                    <th>অবস্থা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>
                    <td class="font-medium">{{ $emp->name }}</td>
                    <td class="text-muted">{{ $emp->phone ?? '—' }}</td>
                    <td>{{ $emp->role_bangla }}</td>
                    <td class="text-right">৳{{ number_format($emp->daily_wage, 0) }}</td>
                    <td class="text-right font-medium {{ $emp->due > 0 ? 'text-success' : 'text-muted' }}">
                        ৳{{ number_format($emp->due, 0) }}
                    </td>
                    <td>
                        <span class="badge {{ $emp->status === 'active' ? 'badge-success' : 'badge-gray' }}">
                            {{ $emp->status === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('employees.show', $emp) }}" class="btn btn-outline btn-sm">লেজার</a>
                            <a href="{{ route('employees.edit', $emp) }}" class="btn btn-outline btn-sm">এডিট</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted" style="padding:20px">কোনো কর্মচারী নেই</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection