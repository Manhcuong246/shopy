@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-5xl mx-auto px-0 sm:px-2">
    <nav class="text-xs sm:text-sm text-slate-500 mb-4 sm:mb-6 overflow-x-auto whitespace-nowrap py-1">
        <a href="{{ route('home') }}" class="hover:text-emerald-600">Trang chủ</a>
        <span class="mx-1">/</span>
        <a href="{{ route('products.category', $product->category->slug) }}" class="hover:text-emerald-600">{{ $product->category->name }}</a>
        <span class="mx-1">/</span>
        <span class="text-slate-800 truncate inline-block max-w-[180px] sm:max-w-none align-bottom">{{ $product->name }}</span>
    </nav>
    <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 overflow-hidden flex flex-col md:flex-row">
        <div class="md:w-1/2">
            <div class="aspect-square bg-slate-100 p-3 sm:p-4">
                @php
                    $mainImg = $product->thumbnail ?? $product->images->first()?->path ?? 'https://via.placeholder.com/500';
                @endphp
                <img src="{{ $mainImg }}" alt="{{ $product->name }}" class="w-full h-full object-contain" id="productMainImage">
            </div>
            @if($product->images->count() > 1)
                <div class="flex gap-2 p-4 border-t border-slate-100 overflow-x-auto">
                    @foreach($product->images as $img)
                        <button type="button" class="shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 border-transparent hover:border-emerald-500 focus:border-emerald-500" onclick="document.getElementById('productMainImage').src='{{ $img->path }}'">
                            <img src="{{ $img->path }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="md:w-1/2 p-4 sm:p-6 md:p-8 flex flex-col">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-2">{{ $product->name }}</h1>
            @if($product->sku)
                <p class="text-sm text-slate-500 mb-4">Mã: {{ $product->sku }}</p>
            @endif
            <div class="flex items-center gap-3 mb-4">
                @if($product->sale_price && $product->sale_price < $product->price)
                    <span class="text-2xl font-bold text-emerald-600">{{ number_format($product->sale_price) }}đ</span>
                    <span class="text-lg text-slate-400 line-through">{{ number_format($product->price) }}đ</span>
                @else
                    <span class="text-2xl font-bold text-emerald-600">{{ number_format($product->price) }}đ</span>
                @endif
            </div>
            <p class="text-slate-600 mb-6">{{ $product->short_description ?? \Illuminate\Support\Str::limit($product->description, 200) }}</p>
            <p class="text-sm text-slate-500 mb-6">Tồn kho: {{ $product->stock }} {{ $product->unit }}</p>
            <form action="{{ route('cart.add') }}" method="POST" class="mt-auto">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex gap-3 mb-4">
                    <label class="flex items-center gap-2">
                        <span class="text-slate-700">Số lượng:</span>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 rounded-lg border border-slate-300 px-2 py-1 text-center">
                    </label>
                </div>
                <button type="submit" class="w-full bg-emerald-600 text-white py-3 rounded-lg font-semibold hover:bg-emerald-700">
                    Thêm vào giỏ hàng
                </button>
            </form>
        </div>
    </div>
    @if($product->description)
        <div class="mt-6 sm:mt-8 bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-4 sm:p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Mô tả sản phẩm</h2>
            <div class="prose prose-slate max-w-none text-slate-600">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
    @endif

    <section class="mt-6 sm:mt-8 bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-4 sm:p-6">
        <h2 class="text-base sm:text-lg font-bold text-slate-800 mb-4">Bình luận ({{ $product->comments->count() }})</h2>
        @auth
            <form action="{{ route('comments.store') }}" method="POST" class="mb-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <textarea name="content" rows="3" required placeholder="Viết bình luận..." class="w-full rounded-lg border border-slate-300 px-3 py-2 mb-2"></textarea>
                <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Gửi bình luận</button>
            </form>
        @else
            <p class="text-slate-500 mb-4"><a href="{{ route('login') }}" class="text-emerald-600 hover:underline">Đăng nhập</a> để bình luận.</p>
        @endauth
        <div class="space-y-4">
            @forelse($product->comments as $comment)
                <div class="flex gap-3 border-b border-slate-100 pb-4 last:border-0">
                    <img src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) }}" alt="" class="w-10 h-10 rounded-full object-cover shrink-0">
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="font-medium text-slate-800">{{ $comment->user->name }}</span>
                            @php $rank = $comment->user->getRankLabel(); @endphp
                            @if($rank)
                                <span class="px-2 py-0.5 rounded text-xs font-medium
                                    @if($rank === 'vàng') bg-amber-200 text-amber-900
                                    @elseif($rank === 'bạc') bg-slate-200 text-slate-700
                                    @else bg-amber-100 text-amber-800 @endif">
                                    Rank {{ $rank }}
                                </span>
                            @endif
                            @if($comment->user->hasPurchasedProduct($product->id))
                                <span class="px-2 py-0.5 rounded text-xs bg-emerald-100 text-emerald-800 font-medium">Đã mua hàng</span>
                            @endif
                        </div>
                        <p class="text-slate-600 text-sm">{{ $comment->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-slate-700 mt-1">{{ $comment->content }}</p>
                    </div>
                </div>
            @empty
                <p class="text-slate-500">Chưa có bình luận.</p>
            @endforelse
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="mt-8 sm:mt-12">
            <h2 class="text-lg sm:text-xl font-bold text-slate-800 mb-4 sm:mb-6">Sản phẩm liên quan</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach($related as $p)
                    @include('products._card', ['product' => $p])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
