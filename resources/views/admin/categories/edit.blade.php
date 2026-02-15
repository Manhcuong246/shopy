@extends('admin.layouts.app')

@section('title', 'Sửa danh mục')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Sửa danh mục</h1>
<form action="{{ route('admin.categories.update', $category) }}" method="POST" class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6 max-w-lg">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Tên danh mục *</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Mô tả</label>
        <textarea name="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">URL ảnh</label>
        <input type="text" name="image" value="{{ old('image', $category->image) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4 flex gap-4">
        <div>
            <label class="block text-slate-700 font-medium mb-1">Thứ tự</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" class="w-24 rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div class="flex items-end">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="rounded"> Hiển thị</label>
        </div>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Cập nhật</button>
        <a href="{{ route('admin.categories.index') }}" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300">Hủy</a>
    </div>
</form>
@endsection
