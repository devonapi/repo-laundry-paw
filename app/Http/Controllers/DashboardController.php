<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const ACTIVE = ['received', 'washing', 'drying', 'ironing', 'packing'];
    private const FINISHED = ['done', 'picked_up'];

    public function staff(): View
    {
        $activeOrdersCount = Order::whereIn('laundry_status', self::ACTIVE)->count();
        $completedOrdersCount = Order::whereIn('laundry_status', self::FINISHED)->count();
        $unpaidOrdersCount = Order::where('payment_status', 'unpaid')->count();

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