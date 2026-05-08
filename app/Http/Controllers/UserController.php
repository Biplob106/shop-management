<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'role'     => ['required', 'in:admin,manager'],
            'password' => ['required', Password::min(6), 'confirmed'],
        ], [
            'name.required'     => 'নাম দিন।',
            'email.required'    => 'ইমেইল দিন।',
            'email.unique'      => 'এই ইমেইল ইতিমধ্যে ব্যবহৃত।',
            'role.required'     => 'ভূমিকা নির্বাচন করুন।',
            'password.required' => 'পাসওয়ার্ড দিন।',
            'password.confirmed'=> 'পাসওয়ার্ড মিলছে না।',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'password'  => Hash::make($request->password),
            'is_active' => true,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'নতুন ব্যবহারকারী তৈরি হয়েছে।');
    }

    public function edit(User $user)
    {
        abort_if($user->isSuperAdmin(), 403);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isSuperAdmin(), 403);

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'     => ['required', 'in:admin,manager'],
            'password' => ['nullable', Password::min(6), 'confirmed'],
        ], [
            'name.required'      => 'নাম দিন।',
            'email.required'     => 'ইমেইল দিন।',
            'email.unique'       => 'এই ইমেইল ইতিমধ্যে ব্যবহৃত।',
            'role.required'      => 'ভূমিকা নির্বাচন করুন।',
            'password.confirmed' => 'পাসওয়ার্ড মিলছে না।',
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'ব্যবহারকারী আপডেট হয়েছে।');
    }

    public function destroy(User $user)
    {
        abort_if($user->isSuperAdmin(), 403);
        abort_if($user->id === auth()->id(), 403);

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'ব্যবহারকারী মুছে ফেলা হয়েছে।');
    }
}
