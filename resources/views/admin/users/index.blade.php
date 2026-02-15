@extends('admin.layouts.app')

@section('title', 'Tài khoản')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Tài khoản</h1>
<form method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
    <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 w-full sm:w-auto">
        <option value="">Tất cả vai trò</option>
        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
        <option value="employee" {{ request('role') === 'employee' ? 'selected' : '' }}>Nhân viên</option>
        <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Khách hàng</option>
    </select>
    <button type="submit" class="bg-slate-200 px-4 py-2 rounded-lg">Lọc</button>
</form>
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
    <table class="w-full min-w-[500px]">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left p-3 text-slate-600">Tên</th>
                <th class="text-left p-3 text-slate-600">Email</th>
                <th class="text-left p-3 text-slate-600">Vai trò</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
                <tr class="border-t border-slate-100">
                    <td class="p-3 font-medium">{{ $u->name }}</td>
                    <td class="p-3 text-slate-600">{{ $u->email }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs
                            @if($u->role === 'admin') bg-purple-100 text-purple-800
                            @elseif($u->role === 'employee') bg-blue-100 text-blue-800
                            @else bg-slate-100 text-slate-600 @endif">
                            {{ ['admin'=>'Quản trị viên','employee'=>'Nhân viên','customer'=>'Khách hàng'][$u->role] ?? $u->role }}
                        </span>
                    </td>
                    <td class="p-3">
                        <a href="{{ route('admin.users.edit', $u) }}" class="text-emerald-600 hover:underline">Sửa</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-6 text-slate-500">Chưa có tài khoản.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="p-4">{{ $users->links() }}</div>
</div>
@endsection
