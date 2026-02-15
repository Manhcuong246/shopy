@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<section class="mb-12 -mx-4 md:-mx-0">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 text-white">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        <div class="relative px-6 py-12 md:px-14 md:py-16 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-emerald-200 text-sm font-medium uppercase tracking-wider mb-2">Mua sắm trực tuyến</p>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Chào mừng đến {{ config('app.name') }}</h1>
                <p class="text-emerald-100 text-lg md:text-xl mb-8">Hàng ngàn sản phẩm chất lượng, giao hàng tận nơi. Ưu đãi mỗi ngày.</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-white text-emerald-700 px-6 py-3.5 rounded-xl font-semibold hover:bg-emerald-50 shadow-lg transition">
                    Xem tất cả sản phẩm
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@if($categories->isNotEmpty())
<section class="mb-8 sm:mb-12">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Danh mục</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        @foreach($categories as $cat)
            <a href="{{ route('products.category', $cat->slug) }}" class="group block bg-white rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg hover:border-emerald-300 transition">
                <div class="aspect-square overflow-hidden bg-slate-100">
                    <img src="{{ $cat->image ?? 'https://via.placeholder.com/200' }}" alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-3 text-center">
                    <span class="font-medium text-slate-800 group-hover:text-emerald-600">{{ $cat->name }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

@if($featuredProducts->isNotEmpty())
<section class="mb-8 sm:mb-12">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Sản phẩm nổi bật</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        @foreach($featuredProducts as $product)
            @include('products._card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif

@if($latestProducts->isNotEmpty())
<section>
    <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Sản phẩm mới</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        @foreach($latestProducts as $product)
            @include('products._card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif
@endsection
