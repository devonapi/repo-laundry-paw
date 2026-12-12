<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['customer', 'staff', 'service'])
            ->latest('id')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $services = Service::orderBy('name')->get();

        return view('orders.create', compact('customers', 'services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'weight_kg' => ['required', 'numeric', 'min:0.1'],
            'payment_status' => ['required', 'in:belum_lunas,lunas'],
            'order_date' => ['required', 'date'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $totalPrice = round((float) $validated['weight_kg'] * (float) $service->price_per_kg, 2);

        $datePart = now()->format('Ymd');
        $countToday = Order::whereDate('created_at', today())->count() + 1;
        $invoiceNumber = sprintf('INV-%s-%03d', $datePart, $countToday);

        $staffId = Auth::id() ?? User::where('role', 'staff')->value('id') ?? 1;

        Order::create([
            'invoice_number' => $invoiceNumber,
            'customer_id' => $validated['customer_id'],
            'staff_id' => $staffId,
            'service_id' => $service->id,
            'weight_kg' => $validated['weight_kg'],
            'total_price' => $totalPrice,
            'laundry_status' => 'baju_masuk',
            'payment_status' => $validated['payment_status'],
            'order_date' => $validated['order_date'],
        ]);

        return redirect()
            ->route('orders.index')
            ->with('success', "Pesanan {$invoiceNumber} berhasil disimpan (Total: Rp " . number_format($totalPrice, 0, ',', '.') . ').');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'laundry_status' => ['required', 'in:baju_masuk,selesai'],
            'payment_status' => ['required', 'in:belum_lunas,lunas'],
        ]);

        $order->update($validated);

        return redirect()
            ->route('orders.index')
            ->with('success', "Status pesanan {$order->invoice_number} berhasil diperbarui.");
    }
}