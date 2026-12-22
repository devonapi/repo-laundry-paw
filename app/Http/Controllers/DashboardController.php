<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function staff(): View
    {
        $activeOrdersCount = Order::where('laundry_status', 'baju_masuk')->count();
        $completedOrdersCount = Order::where('laundry_status', 'selesai')->count();
        $unpaidOrdersCount = Order::where('payment_status', 'belum_lunas')->count();

        $recentOrders = Order::with(['customer', 'service'])
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboards.staff', compact(
            'activeOrdersCount',
            'completedOrdersCount',
            'unpaidOrdersCount',
            'recentOrders'
        ));
    }

    public function customer(Request $request): View
    {
        $orders = Order::with('service')
            ->where('customer_id', $request->user()->id)
            ->latest('id')
            ->get();

        return view('dashboards.customer', compact('orders'));
    }
}