<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'orders_total' => Order::count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'customers' => User::where('role', 'customer')->count(),
            'revenue_today' => Order::whereDate('created_at', today())->where('status', 'delivered')->sum('total'),
            'revenue_total' => Order::where('status', 'delivered')->sum('total'),
        ];

        $recentOrders = Order::with('user')->latest()->take(10)->get();

        $revenueChart = $this->getRevenueChartData(14);

        return view('admin.dashboard', compact('stats', 'recentOrders', 'revenueChart'));
    }

    private function getRevenueChartData(int $days): array
    {
        $labels = [];
        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');
            $data[] = (int) Order::whereDate('created_at', $date)->where('status', 'delivered')->sum('total');
        }
        return ['labels' => $labels, 'data' => $data];
    }
}
