@extends('admin.layouts.app')

@section('title', 'Đơn hàng #' . $order->code)

@section('content')
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Đơn hàng #{{ $order->code }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="text-slate-600 hover:underline text-sm sm:text-base">← Danh sách đơn</a>
</div>
<div class="grid md:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-6">
    <div class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6">
        <h2 class="font-bold text-slate-800 mb-3">Thông tin giao hàng</h2>
        <p class="font-medium">{{ $order->customer_name }}</p>
        <p class="text-slate-600">{{ $order->customer_phone }} · {{ $order->customer_email }}</p>
        <p class="text-slate-600">{{ $order->customer_address }}</p>
        @if($order->note)<p class="text-slate-500 mt-2">Ghi chú: {{ $order->note }}</p>@endif
    </div>
    <div class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6">
        <h2 class="font-bold text-slate-800 mb-3">Cập nhật trạng thái</h2>
        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
            @csrf
            @method('PUT')
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 flex-1">
                @foreach(['pending'=>'Chờ xử lý','confirmed'=>'Đã xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'] as $val => $label)
                    <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Cập nhật</button>
        </form>
    </div>
</div>
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
    <table class="w-full min-w-[400px]">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left p-3 text-slate-600">Sản phẩm</th>
                <th class="text-right p-3 text-slate-600">Đơn giá</th>
                <th class="text-center p-3 text-slate-600">SL</th>
                <th class="text-right p-3 text-slate-600">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr class="border-t border-slate-100">
                    <td class="p-3">{{ $item->product_name }}</td>
                    <td class="p-3 text-right">{{ number_format($item->price) }}đ</td>
                    <td class="p-3 text-center">{{ $item->quantity }}</td>
                    <td class="p-3 text-right">{{ number_format($item->total) }}đ</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-wrap justify-end gap-2 sm:gap-4 text-sm sm:text-base">
        <span>Tạm tính: {{ number_format($order->subtotal) }}đ</span>
        <span>Phí ship: {{ number_format($order->shipping_fee) }}đ</span>
        <span class="font-bold">Tổng: {{ number_format($order->total) }}đ</span>
    </div>
</div>
@endsection
