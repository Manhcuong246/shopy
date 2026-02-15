@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Đơn hàng của tôi</h1>

@forelse($orders as $order)
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6">
        <div class="p-3 sm:p-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
            <div class="min-w-0">
                <span class="font-medium text-slate-800">#{{ $order->code }}</span>
                <span class="text-slate-500 text-xs sm:text-sm ml-1 sm:ml-2 block sm:inline">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-1 rounded text-sm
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
                <a href="{{ route('orders.show', $order->id) }}" class="text-emerald-600 hover:underline font-medium">Chi tiết</a>
            </div>
        </div>
        <ul class="p-3 sm:p-4 divide-y divide-slate-100">
            @foreach($order->items as $item)
                <li class="py-2 flex justify-between text-sm">
                    <span>{{ $item->product_name }} x {{ $item->quantity }}</span>
                    <span>{{ number_format($item->total) }}đ</span>
                </li>
            @endforeach
        </ul>
        <div class="p-3 sm:p-4 border-t border-slate-200 text-right font-bold text-slate-800 text-sm sm:text-base">
            Tổng: {{ number_format($order->total) }}đ
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-600">
        Bạn chưa có đơn hàng nào.
    </div>
@endforelse

<div class="mt-6">
    {{ $orders->links() }}
</div>
@endsection
