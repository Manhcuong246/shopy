@php
    $img = $product->thumbnail ?? $product->images->first()?->path ?? 'https://via.placeholder.com/300';
@endphp
<article class="bg-white rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg transition group">
    <a href="{{ route('products.show', $product->slug) }}" class="block aspect-square overflow-hidden bg-slate-100">
        <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
    </a>
    <div class="p-4">
        <a href="{{ route('products.show', $product->slug) }}" class="font-medium text-slate-800 hover:text-emerald-600 line-clamp-2">{{ $product->name }}</a>
        <div class="mt-2 flex items-center gap-2">
            @if($product->sale_price && $product->sale_price < $product->price)
                <span class="text-lg font-bold text-emerald-600">{{ number_format($product->sale_price) }}đ</span>
                <span class="text-sm text-slate-400 line-through">{{ number_format($product->price) }}đ</span>
            @else
                <span class="text-lg font-bold text-emerald-600">{{ number_format($product->price) }}đ</span>
            @endif
        </div>
        <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-emerald-700">
                Thêm vào giỏ
            </button>
        </form>
    </div>
</article>
