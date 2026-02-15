@extends('layouts.app')

@section('title', 'Đơn hàng #' . $order->code)

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Đơn hàng #{{ $order->code }}</h1>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6">
        <div class="p-4 sm:p-6 border-b border-slate-200">
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-500">Ngày đặt</p>
                    <p class="font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Trạng thái</p>
                    <p class="font-medium">
                        <span class="px-2 py-1 rounded
                            @if($order->status === 'pending') bg-amber-100 text-amber-800
                            @elseif($order->status === 'delivered') bg-emerald-100 text-emerald-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ [
                                'pending' => 'Chờ xử lý',
                                'confirmed' => 'Đã xác nhận',
                                'processing' => 'Đang xử lý',
                                'shipping' => 'Đang giao',
                                'delivered' => 'Đã giao',
                                'cancelled' => 'Đã hủy',
                            ][$order->status] ?? $order->status }}
                        </span>
                    </p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-slate-500">Giao đến</p>
                    <p class="font-medium">{{ $order->customer_name }}</p>
                    <p class="text-slate-600">{{ $order->customer_phone }} · {{ $order->customer_email }}</p>
                    <p class="text-slate-600">{{ $order->customer_address }}</p>
                </div>
            </div>
        </div>
        <ul class="divide-y divide-slate-200">
            @foreach($order->items as $item)
                <li class="p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                    @php
                        $product = $item->product;
                        $img = $product && $product->thumbnail ? $product->thumbnail : ($product && $product->images->isNotEmpty() ? $product->images->first()->path : 'https://via.placeholder.com/80');
                    @endphp
                    @if($product)
                        <img src="{{ $img }}" alt="" class="w-16 h-16 object-cover rounded-lg">
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-800">{{ $item->product_name }}</p>
                        <p class="text-sm text-slate-500">{{ number_format($item->price) }}đ x {{ $item->quantity }}</p>
                    </div>
                    <p class="font-medium shrink-0">{{ number_format($item->total) }}đ</p>
                </li>
            @endforeach
        </ul>
        <div class="p-6 bg-slate-50 border-t border-slate-200 space-y-2">
            <div class="flex justify-between text-slate-700">
                <span>Tạm tính</span>
                <span>{{ number_format($order->subtotal) }}đ</span>
            </div>
            <div class="flex justify-between text-slate-700">
                <span>Phí vận chuyển</span>
                <span>{{ number_format($order->shipping_fee) }}đ</span>
            </div>
            <div class="flex justify-between text-lg font-bold text-slate-800 pt-2">
                <span>Tổng cộng</span>
                <span>{{ number_format($order->total) }}đ</span>
            </div>
        </div>
    </div>

    <a href="{{ route('products.index') }}" class="inline-block text-emerald-600 hover:underline font-medium">← Tiếp tục mua sắm</a>
    @auth
        <a href="{{ route('orders.index') }}" class="ml-4 inline-block text-emerald-600 hover:underline font-medium">Xem tất cả đơn hàng</a>
    @endauth
</div>
@endsection
