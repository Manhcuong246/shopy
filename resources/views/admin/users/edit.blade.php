@extends('admin.layouts.app')

@section('title', 'Sửa tài khoản')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Sửa tài khoản</h1>
<form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6 max-w-lg">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Họ tên *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Số điện thoại</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Địa chỉ</label>
        <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address', $user->address) }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Vai trò *</label>
        <select name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Khách hàng</option>
            <option value="employee" {{ old('role', $user->role) === 'employee' ? 'selected' : '' }}>Nhân viên</option>
            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Cập nhật</button>
        <a href="{{ route('admin.users.index') }}" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300">Hủy</a>
    </div>
</form>
@endsection
