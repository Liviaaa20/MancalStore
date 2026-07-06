<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalOrders = Order::count();
        $ordersInProgress = Order::whereNotIn('status', ['selesai', 'diambil', 'menunggu'])->count();
        $ordersCompleted = Order::whereIn('status', ['selesai', 'diambil'])->count();
        $totalCustomers = Customer::count();
        $lateOrders = Order::where('deadline', '<', now()->toDateString())
            ->whereNotIn('status', ['selesai', 'diambil'])
            ->count();

        // Revenue Statistics
        $totalRevenue = Order::sum('total_price');
        $totalPaid = Order::sum('paid_amount');
        $totalDP = Order::sum('dp_amount');
        $remainingPayment = $totalRevenue - $totalPaid;

        // Orders by Status
        $ordersByStatus = [];
        foreach (Order::statuses() as $key => $label) {
            $ordersByStatus[$label] = Order::where('status', $key)->count();
        }

        // Revenue by Month (last 6 months)
        $revenueByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenue = Order::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_price');
            $revenueByMonth[$month->format('M Y')] = $revenue;
        }

        // Product Type Distribution
        $productDistribution = Order::selectRaw('product_type, count(*) as count')
            ->groupBy('product_type')
            ->get()
            ->pluck('count', 'product_type')
            ->toArray();

        // Upcoming orders (nearest deadline)
        $upcomingOrders = Order::whereNotIn('status', ['selesai', 'diambil'])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Recent orders
        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalOrders' => $totalOrders,
            'ordersInProgress' => $ordersInProgress,
            'ordersCompleted' => $ordersCompleted,
            'totalCustomers' => $totalCustomers,
            'lateOrders' => $lateOrders,
            'totalRevenue' => $totalRevenue,
            'totalPaid' => $totalPaid,
            'totalDP' => $totalDP,
            'remainingPayment' => $remainingPayment,
            'ordersByStatus' => $ordersByStatus,
            'revenueByMonth' => $revenueByMonth,
            'productDistribution' => $productDistribution,
            'upcomingOrders' => $upcomingOrders,
            'recentOrders' => $recentOrders,
        ]);
    }
}
