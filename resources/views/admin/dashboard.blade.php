@extends('admin.layouts.app')

@section('title', 'Tổng quan')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold text-slate-800 mb-4 sm:mb-6">Tổng quan</h1>
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 mb-4 sm:mb-6">
    <div class="bg-white rounded-xl p-3 sm:p-4 shadow border border-slate-200">
        <p class="text-slate-500 text-xs sm:text-sm">Đơn hôm nay</p>
        <p class="text-xl sm:text-2xl font-bold text-slate-800">{{ $stats['orders_today'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-3 sm:p-4 shadow border border-slate-200">
        <p class="text-slate-500 text-xs sm:text-sm">Tổng đơn hàng</p>
        <p class="text-xl sm:text-2xl font-bold text-slate-800">{{ $stats['orders_total'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-3 sm:p-4 shadow border border-slate-200">
        <p class="text-slate-500 text-xs sm:text-sm">Doanh thu hôm nay</p>
        <p class="text-lg sm:text-xl font-bold text-emerald-600">{{ number_format($stats['revenue_today']) }}đ</p>
    </div>
    <div class="bg-white rounded-xl p-3 sm:p-4 shadow border border-slate-200">
        <p class="text-slate-500 text-xs sm:text-sm">Tổng doanh thu</p>
        <p class="text-lg sm:text-xl font-bold text-emerald-600">{{ number_format($stats['revenue_total']) }}đ</p>
    </div>
    <div class="bg-white rounded-xl p-3 sm:p-4 shadow border border-slate-200">
        <p class="text-slate-500 text-xs sm:text-sm">Khách hàng</p>
        <p class="text-xl sm:text-2xl font-bold text-slate-800">{{ $stats['customers'] }}</p>
    </div>
</div>
<div class="bg-white rounded-xl shadow border border-slate-200 p-4 sm:p-6 mb-6 sm:mb-8">
    <h2 class="font-bold text-slate-800 mb-4 text-sm sm:text-base">Biểu đồ doanh thu (14 ngày gần nhất - đơn đã giao)</h2>
    <div class="h-56 sm:h-64">
        <canvas id="revenueChart"></canvas>
    </div>
</div>
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
    <h2 class="p-3 sm:p-4 border-b border-slate-200 font-bold text-slate-800 text-sm sm:text-base">Đơn hàng mới nhất</h2>
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <table class="w-full min-w-[500px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left p-3 text-slate-600">Mã</th>
                    <th class="text-left p-3 text-slate-600">Khách hàng</th>
                    <th class="text-right p-3 text-slate-600">Tổng tiền</th>
                    <th class="text-left p-3 text-slate-600">Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr class="border-t border-slate-100">
                        <td class="p-3 font-medium">#{{ $order->code }}</td>
                        <td class="p-3">{{ $order->customer_name }}</td>
                        <td class="p-3 text-right">{{ number_format($order->total) }}đ</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs
                                @if($order->status === 'pending') bg-amber-100 text-amber-800
                                @elseif($order->status === 'delivered') bg-emerald-100 text-emerald-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ ['pending'=>'Chờ xử lý','confirmed'=>'Đã xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'][$order->status] ?? $order->status }}
                            </span>
                        </td>
                        <td class="p-3"><a href="{{ route('admin.orders.show', $order) }}" class="text-emerald-600 hover:underline">Chi tiết</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-slate-500">Chưa có đơn hàng.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($revenueChart['labels']),
            datasets: [{
                label: 'Doanh thu (đ)',
                data: @json($revenueChart['data']),
                backgroundColor: 'rgba(16, 185, 129, 0.6)',
                borderColor: 'rgb(16, 185, 129)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) { return v >= 1000000 ? (v/1000000) + 'tr' : v; }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
