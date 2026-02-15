@extends('layouts.app')

@section('title', 'Cài đặt tài khoản')

@section('content')
<div class="max-w-2xl mx-auto px-0 sm:px-4">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Cài đặt tài khoản</h1>

    <div class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6 mb-6">
        <h2 class="font-bold text-slate-800 mb-4">Hồ sơ &amp; Địa chỉ</h2>
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Họ tên *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Email</label>
                <input type="text" value="{{ $user->email }}" disabled class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-slate-500">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Địa chỉ</label>
                <textarea name="address" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address', $user->address) }}</textarea>
            </div>
            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Lưu hồ sơ</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6 mb-6">
        <h2 class="font-bold text-slate-800 mb-4">Avatar</h2>
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-4">
            <img id="avatarPreview" src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" alt="" class="w-20 h-20 rounded-full object-cover border-2 border-slate-200">
            <form action="{{ route('profile.avatar') }}" method="POST" class="flex-1">
                @csrf
                @method('PUT')
                <input type="url" name="avatar" value="{{ old('avatar', $user->avatar) }}" placeholder="URL ảnh đại diện" class="w-full rounded-lg border border-slate-300 px-3 py-2 mb-2">
                <button type="submit" class="bg-slate-600 text-white px-4 py-2 rounded-lg hover:bg-slate-700">Cập nhật avatar</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6">
        <h2 class="font-bold text-slate-800 mb-4">Đổi mật khẩu</h2>
        <form action="{{ route('profile.password') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Mật khẩu hiện tại *</label>
                <input type="password" name="current_password" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Mật khẩu mới *</label>
                <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 font-medium mb-1">Xác nhận mật khẩu mới *</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700">Đổi mật khẩu</button>
        </form>
    </div>

    @if($user->role === 'customer')
        <div class="mt-6 p-4 bg-slate-100 rounded-xl">
            <p class="text-slate-600 text-sm">Rank của bạn: 
                @php $rank = $user->getRankLabel(); @endphp
                @if($rank)
                    <span class="font-medium text-slate-800">Rank {{ $rank }}</span> (tổng tiêu: {{ number_format($user->getTotalSpent()) }}đ)
                @else
                    <span class="text-slate-500">Chưa đạt rank</span> (đạt 10tr = Đồng, 20tr = Bạc, 50tr = Vàng)
                @endif
            </p>
        </div>
    @endif
</div>
@endsection
