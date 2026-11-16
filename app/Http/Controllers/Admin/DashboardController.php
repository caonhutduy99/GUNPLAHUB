<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $start = $today->copy()->subDays(13);
        $month = $today->copy()->startOfMonth();
        $lastMonth = $month->copy()->subMonth();
        $end = $today->copy()->endOfDay();
        $dateExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m-%d', COALESCE(orders.delivered_at, orders.order_date))"
            : 'DATE(COALESCE(orders.delivered_at, orders.order_date))';
        $dailyRevenue = Order::revenue()->deliveredBetween($start, $end)
            ->selectRaw($dateExpression.' as day, SUM(total_amount) as total')->groupBy('day')->get()->keyBy('day');
        $dailyOrders = Order::whereBetween('order_date', [$start, $end])
            ->selectRaw('DATE(order_date) as day, COUNT(*) as total')->groupBy('day')->get()->keyBy('day');
        $revenueSeries = collect(range(0, 13))->map(function ($offset) use ($start, $dailyRevenue, $dailyOrders) {
            $date = $start->copy()->addDays($offset);
            $key = $date->format('Y-m-d');
            return ['label' => $date->format('d/m'), 'value' => (float) ($dailyRevenue->get($key)->total ?? 0), 'orders' => (int) ($dailyOrders->get($key)->total ?? 0)];
        });
        $revenueMonth = (float) Order::revenue()->deliveredBetween($month, $end)->sum('total_amount');
        $previousRevenue = (float) Order::revenue()->deliveredBetween($lastMonth, $month->copy()->subSecond())->sum('total_amount');
        return view('admin.dashboard', [
            'userCount' => User::where('role', 'customer')->count(),
            'productCount' => Product::count(),
            'pendingCount' => Order::needsAction()->count(),
            'revenueToday' => (float) Order::revenue()->deliveredBetween($today, $end)->sum('total_amount'),
            'revenueMonth' => $revenueMonth,
            'previousRevenue' => $previousRevenue,
            'pendingConfirm' => Order::where('status', Order::PENDING)->count(),
            'pendingCancel' => Order::where('status', Order::CANCEL_PENDING)->count(),
            'pendingReturn' => Order::where('status', Order::RETURN_PENDING)->count(),
            'failedDelivery' => Order::where('status', Order::DELIVERY_FAILED)->count(),
            'zeroStock' => Product::where('status', '!=', 'Ngừng kinh doanh')->where('stock_quantity', 0)->count(),
            'messageCount' => ContactMessage::count(),
            'periodOrders' => Order::whereBetween('order_date', [$start, $end])->count(),
            'revenueSeries' => $revenueSeries,
            'statusCounts' => Order::selectRaw('status, COUNT(*) as total')->groupBy('status')->orderByDesc('total')->get(),
            'recentOrders' => Order::orderByDesc('order_date')->orderByDesc('id')->limit(5)->get(),
            'lowStockCount' => Product::where('status', '!=', 'Ngừng kinh doanh')->where('stock_quantity', '<=', 5)->count(),
            'lowestStock' => Product::where('status', '!=', 'Ngừng kinh doanh')->min('stock_quantity'),
            'lowStockProducts' => Product::where('status', '!=', 'Ngừng kinh doanh')->where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->orderBy('name')->limit(5)->get(),
        ]);
    }
}
