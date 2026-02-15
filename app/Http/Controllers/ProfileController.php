<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);
        $user->update($validated);
        return back()->with('success', 'Đã cập nhật hồ sơ.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
        ]);
        auth()->user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Đã đổi mật khẩu.');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['nullable', 'string', 'max:500'],
        ]);
        auth()->user()->update(['avatar' => $request->avatar ?: null]);
        return back()->with('success', 'Đã cập nhật avatar.');
    }
}
