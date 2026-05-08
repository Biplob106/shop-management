@extends('layouts.app')

@section('title', 'ব্যবহারকারী ব্যবস্থাপনা')
@section('page-title', 'ব্যবহারকারী ব্যবস্থাপনা')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">সকল ব্যবহারকারী</span>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">+ নতুন ব্যবহারকারী</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>নাম</th>
                    <th>ইমেইল</th>
                    <th>ভূমিকা</th>
                    <th>স্ট্যাটাস</th>
                    <th>তৈরির তারিখ</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'super_admin')
                            <span class="badge badge-primary">সুপার অ্যাডমিন</span>
                        @elseif($user->role === 'admin')
                            <span class="badge badge-warning">অ্যাডমিন</span>
                        @else
                            <span class="badge badge-gray">ম্যানেজার</span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">সক্রিয়</span>
                        @else
                            <span class="badge badge-danger">নিষ্ক্রিয়</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        @unless($user->isSuperAdmin())
                        <div class="flex gap-2">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-outline btn-sm">সম্পাদনা</a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('এই ব্যবহারকারী মুছে ফেলবেন?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">মুছুন</button>
                            </form>
                        </div>
                        @endunless
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted" style="padding:24px">কোনো ব্যবহারকারী নেই।</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
