@extends('admin.layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Thêm sản phẩm</h1>
<form action="{{ route('admin.products.store') }}" method="POST" class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6 max-w-2xl">
    @csrf
    <div class="grid md:grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-slate-700 font-medium mb-1">Danh mục *</label>
            <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-slate-700 font-medium mb-1">Mã SKU</label>
            <input type="text" name="sku" value="{{ old('sku') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Tên sản phẩm *</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Mô tả ngắn</label>
        <input type="text" name="short_description" value="{{ old('short_description') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">Mô tả</label>
        <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
    </div>
    <div class="grid md:grid-cols-4 gap-4 mb-4">
        <div>
            <label class="block text-slate-700 font-medium mb-1">Giá *</label>
            <input type="number" name="price" value="{{ old('price') }}" required min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-slate-700 font-medium mb-1">Giá khuyến mãi</label>
            <input type="number" name="sale_price" value="{{ old('sale_price') }}" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-slate-700 font-medium mb-1">Tồn kho</label>
            <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-slate-700 font-medium mb-1">Đơn vị</label>
            <input type="text" name="unit" value="{{ old('unit', 'cái') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
    </div>
    <div class="mb-4">
        <label class="block text-slate-700 font-medium mb-1">URL ảnh</label>
        <input type="text" name="thumbnail" value="{{ old('thumbnail') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div class="mb-4 flex gap-4">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded"> Nổi bật</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded"> Hiển thị</label>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Lưu</button>
        <a href="{{ route('admin.products.index') }}" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300">Hủy</a>
    </div>
</form>
@endsection
