@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="max-w-md mx-auto px-2 sm:px-0">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Đăng ký tài khoản</h1>
    <form action="{{ route('register') }}" method="POST" class="bg-white p-4 sm:p-6 rounded-xl shadow-md border border-slate-200">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Họ tên</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ</label>
            <textarea name="address" id="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('address') }}</textarea>
        </div>
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mật khẩu</label>
            <input type="password" name="password" id="password" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700">
            Đăng ký
        </button>
    </form>
    <p class="mt-4 text-center text-slate-600">
        Đã có tài khoản? <a href="{{ route('login') }}" class="text-emerald-600 hover:underline">Đăng nhập</a>
    </p>
</div>
@endsection
