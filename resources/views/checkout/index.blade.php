@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Thanh toán</h1>

<form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-6 lg:gap-8">
    @csrf
    <div class="lg:w-2/3 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <h2 class="font-bold text-slate-800 mb-4">Thông tin giao hàng</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="customer_name" class="block text-sm font-medium text-slate-700 mb-1">Họ tên *</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', $user?->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="customer_email" class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                    <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', $user?->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="customer_phone" class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại *</label>
                    <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', $user?->phone) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="md:col-span-2">
                    <label for="customer_address" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ *</label>
                    <textarea name="customer_address" id="customer_address" rows="2" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500">{{ old('customer_address', $user?->address) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="note" class="block text-sm font-medium text-slate-700 mb-1">Ghi chú</label>
                    <textarea name="note" id="note" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500">{{ old('note') }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="lg:w-1/3">
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6 lg:sticky lg:top-24">
            <h2 class="font-bold text-slate-800 mb-4">Đơn hàng</h2>
            <ul class="space-y-3 mb-4">
                @foreach($items as $item)
                    <li class="flex justify-between text-sm">
                        <span class="text-slate-700">{{ $item->product->name }} x {{ $item->quantity }}</span>
                        <span class="font-medium">{{ number_format($item->subtotal) }}đ</span>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-slate-200 pt-4 space-y-2">
                <div class="flex justify-between text-slate-700">
                    <span>Tạm tính</span>
                    <span>{{ number_format($subtotal) }}đ</span>
                </div>
                <div class="flex justify-between text-slate-700">
                    <span>Phí vận chuyển</span>
                    <span>{{ number_format($shippingFee) }}đ</span>
                </div>
                <div class="flex justify-between text-lg font-bold text-slate-800 pt-2">
                    <span>Tổng cộng</span>
                    <span>{{ number_format($total) }}đ</span>
                </div>
            </div>
            <button type="submit" class="w-full mt-6 bg-emerald-600 text-white py-3 rounded-lg font-semibold hover:bg-emerald-700">
                Đặt hàng
            </button>
        </div>
    </div>
</form>
@endsection
