@extends('layouts.app')

@section('title', isset($category) ? $category->name : 'Sản phẩm')

@section('content')
<div class="flex flex-col md:flex-row gap-6 md:gap-8">
    <aside class="md:w-56 shrink-0">
        <h3 class="font-bold text-slate-800 mb-3 text-sm sm:text-base">Danh mục</h3>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('products.index') }}" class="block py-2 px-3 rounded-lg {{ !isset($category) ? 'bg-emerald-100 text-emerald-800 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                    Tất cả
                </a>
            </li>
            @foreach($categories as $c)
                <li>
                    <a href="{{ route('products.category', $c->slug) }}" class="block py-2 px-3 rounded-lg {{ (isset($category) && $category->id === $c->id) ? 'bg-emerald-100 text-emerald-800 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ $c->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </aside>
    <div class="flex-1">
        @if(isset($category))
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-slate-600 mb-6">{{ $category->description }}</p>
            @endif
        @else
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Tất cả sản phẩm</h1>
        @endif
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($products as $product)
                @include('products._card', ['product' => $product])
            @empty
                <p class="col-span-full text-slate-500">Chưa có sản phẩm.</p>
            @endforelse
        </div>
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
