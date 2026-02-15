@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="max-w-md mx-auto px-2 sm:px-0">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Đăng nhập</h1>
    <form action="{{ route('login') }}" method="POST" class="bg-white p-4 sm:p-6 rounded-xl shadow-md border border-slate-200">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mật khẩu</label>
            <input type="password" name="password" id="password" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="mb-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span class="text-sm text-slate-600">Ghi nhớ đăng nhập</span>
            </label>
        </div>
        <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700">
            Đăng nhập
        </button>
    </form>
    <p class="mt-4 text-center text-slate-600">
        Chưa có tài khoản? <a href="{{ route('register') }}" class="text-emerald-600 hover:underline">Đăng ký</a>
    </p>
</div>
@endsection
