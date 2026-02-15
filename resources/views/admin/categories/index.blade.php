@extends('admin.layouts.app')

@section('title', 'Danh mục')

@section('content')
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Danh mục</h1>
    <a href="{{ route('admin.categories.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 text-center sm:text-left">Thêm danh mục</a>
</div>
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
    <table class="w-full min-w-[400px]">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left p-3 text-slate-600">Tên</th>
                <th class="text-left p-3 text-slate-600">Slug</th>
                <th class="text-center p-3 text-slate-600">Thứ tự</th>
                <th class="text-center p-3 text-slate-600">Trạng thái</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
                <tr class="border-t border-slate-100">
                    <td class="p-3 font-medium">{{ $cat->name }}</td>
                    <td class="p-3 text-slate-500">{{ $cat->slug }}</td>
                    <td class="p-3 text-center">{{ $cat->sort_order }}</td>
                    <td class="p-3 text-center">{{ $cat->is_active ? 'Bật' : 'Tắt' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-emerald-600 hover:underline mr-2">Sửa</a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Xóa danh mục này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-slate-500">Chưa có danh mục.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="p-4">{{ $categories->links() }}</div>
</div>
@endsection
