@extends('admin.layouts.app')

@section('title', 'Sản phẩm')

@section('content')
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Sản phẩm</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 text-center sm:text-left">Thêm sản phẩm</a>
</div>
<form method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
    <select name="category_id" class="rounded-lg border border-slate-300 px-3 py-2 w-full sm:w-auto">
        <option value="">Tất cả danh mục</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
    </select>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên..." class="rounded-lg border border-slate-300 px-3 py-2 w-full sm:flex-1 sm:min-w-0">
    <button type="submit" class="bg-slate-200 px-4 py-2 rounded-lg">Lọc</button>
</form>
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
    <table class="w-full min-w-[600px]">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left p-3 text-slate-600">Sản phẩm</th>
                <th class="text-left p-3 text-slate-600">Danh mục</th>
                <th class="text-right p-3 text-slate-600">Giá</th>
                <th class="text-center p-3 text-slate-600">Tồn kho</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr class="border-t border-slate-100">
                    <td class="p-3">
                        <div class="flex items-center gap-2">
                            @php $img = $p->thumbnail ?? $p->images->first()?->path ?? ''; @endphp
                            @if($img)<img src="{{ $img }}" alt="" class="w-10 h-10 object-cover rounded">@endif
                            <span class="font-medium">{{ $p->name }}</span>
                        </div>
                    </td>
                    <td class="p-3 text-slate-500">{{ $p->category->name ?? '-' }}</td>
                    <td class="p-3 text-right">{{ number_format($p->price) }}đ</td>
                    <td class="p-3 text-center">{{ $p->stock }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-emerald-600 hover:underline mr-2">Sửa</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Xóa sản phẩm này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-slate-500">Chưa có sản phẩm.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="p-4">{{ $products->links() }}</div>
</div>
@endsection
