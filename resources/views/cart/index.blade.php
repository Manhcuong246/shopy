@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Giỏ hàng</h1>

@if(empty($items))
    <div class="bg-white rounded-xl border border-slate-200 p-8 sm:p-12 text-center">
        <p class="text-slate-600 mb-4">Giỏ hàng của bạn đang trống.</p>
        <a href="{{ route('products.index') }}" class="inline-block bg-emerald-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-emerald-700">Mua sắm ngay</a>
    </div>
@else
    {{-- Mobile: card list --}}
    <div class="md:hidden space-y-4 mb-6">
        @foreach($items as $item)
            @php $img = $item->product->thumbnail ?? $item->product->images->first()?->path ?? 'https://via.placeholder.com/80'; @endphp
            <div class="bg-white rounded-xl border border-slate-200 p-4 flex gap-4">
                <img src="{{ $img }}" alt="" class="w-20 h-20 object-cover rounded-lg shrink-0">
                <div class="flex-1 min-w-0">
                    <a href="{{ route('products.show', $item->product->slug) }}" class="font-medium text-slate-800 hover:text-emerald-600 line-clamp-2">{{ $item->product->name }}</a>
                    <p class="text-emerald-600 font-medium mt-1">{{ number_format($item->product->display_price) }}đ</p>
                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2 mt-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="w-14 rounded border border-slate-300 px-2 py-1 text-center text-sm">
                        <button type="submit" class="text-emerald-600 text-sm font-medium">Cập nhật</button>
                    </form>
                    <div class="mt-2 flex items-center justify-between">
                        <span class="font-bold text-slate-800">{{ number_format($item->subtotal) }}đ</span>
                        <form action="{{ route('cart.remove', $item->product->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm">Xóa</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{-- Desktop: table --}}
    <div class="hidden md:block bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px]">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left p-4 font-medium text-slate-700">Sản phẩm</th>
                        <th class="text-right p-4 font-medium text-slate-700">Đơn giá</th>
                        <th class="text-center p-4 font-medium text-slate-700">Số lượng</th>
                        <th class="text-right p-4 font-medium text-slate-700">Thành tiền</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr class="border-b border-slate-100">
                            <td class="p-4">
                                <div class="flex items-center gap-4">
                                    @php $img = $item->product->thumbnail ?? $item->product->images->first()?->path ?? 'https://via.placeholder.com/80'; @endphp
                                    <img src="{{ $img }}" alt="" class="w-16 h-16 object-cover rounded-lg">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="font-medium text-slate-800 hover:text-emerald-600">{{ $item->product->name }}</a>
                                </div>
                            </td>
                            <td class="p-4 text-right font-medium">{{ number_format($item->product->display_price) }}đ</td>
                            <td class="p-4">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center justify-center gap-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="w-16 rounded border border-slate-300 px-2 py-1 text-center text-sm">
                                    <button type="submit" class="text-emerald-600 hover:underline text-sm">Cập nhật</button>
                                </form>
                            </td>
                            <td class="p-4 text-right font-medium">{{ number_format($item->subtotal) }}đ</td>
                            <td class="p-4">
                                <form action="{{ route('cart.remove', $item->product->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-6 bg-slate-50 border-t border-slate-200 flex flex-col items-end gap-4">
            <p class="text-xl font-bold text-slate-800">Tổng cộng: {{ number_format($total) }}đ</p>
            <a href="{{ route('checkout.index') }}" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700">Tiến hành thanh toán</a>
        </div>
    </div>
    {{-- Mobile: tổng + nút thanh toán --}}
    <div class="md:hidden bg-white rounded-xl border border-slate-200 p-4 flex flex-col gap-4">
        <p class="text-lg font-bold text-slate-800">Tổng cộng: {{ number_format($total) }}đ</p>
        <a href="{{ route('checkout.index') }}" class="block text-center bg-emerald-600 text-white py-3 rounded-lg font-semibold hover:bg-emerald-700">Tiến hành thanh toán</a>
    </div>
@endif
@endsection
