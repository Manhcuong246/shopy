@extends('admin.layouts.app')

@section('title', 'Đơn hàng')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Đơn hàng</h1>
<form method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 w-full sm:w-auto">
        <option value="">Tất cả trạng thái</option>
        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
        <option value="shipping" {{ request('status') === 'shipping' ? 'selected' : '' }}>Đang giao</option>
        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Đã giao</option>
        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
    </select>
    <button type="submit" class="bg-slate-200 px-4 py-2 rounded-lg">Lọc</button>
</form>
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
    <table class="w-full min-w-[600px]">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left p-3 text-slate-600">Mã</th>
                <th class="text-left p-3 text-slate-600">Khách hàng</th>
                <th class="text-right p-3 text-slate-600">Tổng tiền</th>
                <th class="text-left p-3 text-slate-600">Trạng thái</th>
                <th class="text-left p-3 text-slate-600">Ngày</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr class="border-t border-slate-100">
                    <td class="p-3 font-medium">#{{ $order->code }}</td>
                    <td class="p-3">{{ $order->customer_name }}</td>
                    <td class="p-3 text-right">{{ number_format($order->total) }}đ</td>
                    <td class="p-3">
                        @php
                            $statusLabels = ['pending'=>'Chờ xử lý','confirmed'=>'Đã xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'];
                        @endphp
                        <span class="px-2 py-1 rounded text-xs
                            @if($order->status === 'pending') bg-amber-100 text-amber-800
                            @elseif($order->status === 'delivered') bg-emerald-100 text-emerald-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="p-3 text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3"><a href="{{ route('admin.orders.show', $order) }}" class="text-emerald-600 hover:underline">Chi tiết</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-slate-500">Chưa có đơn hàng.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="p-4">{{ $orders->links() }}</div>
</div>
@endsection
