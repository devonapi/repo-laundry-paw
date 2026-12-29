<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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
        $staffs    = User::where('role', 'staff')->orderBy('name')->get();
        $services  = Service::orderBy('name')->get();

        return view('orders.create', compact('customers', 'staffs', 'services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'customer')),
            ],
            'staff_name'     => ['required', 'string', 'max:120'],
            'service_id'     => ['required', 'exists:services,id'],
            'weight_kg'      => ['required', 'numeric', 'min:0.1'],
            'payment_status' => ['required', 'in:' . implode(',', array_keys(Order::PAYMENT_STATUSES))],
            'order_date'     => ['required', 'date'],
        ]);

        $staffNameInput = trim($validated['staff_name']);

        $staff = User::where('role', 'staff')
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($staffNameInput)])
            ->first();

        if (! $staff) {
            $currentUser = Auth::user();
            $staff = ($currentUser && $currentUser->role === 'staff')
                ? $currentUser
                : User::where('role', 'staff')->orderBy('id')->first();
        }

        if (! $staff) {
            return back()
                ->withInput()
                ->withErrors(['staff_name' => 'Akun staff belum tersedia di sistem.']);
        }

        $service    = Service::findOrFail($validated['service_id']);
        $pricePerKg = (float) ($service->price_per_kg ?? $service->price ?? 0);
        $totalPrice = round((float) $validated['weight_kg'] * $pricePerKg, 2);

        $order = DB::transaction(function () use ($validated, $staff, $staffNameInput, $service, $totalPrice) {
            $lastInvoice = Order::where('invoice_number', 'like', 'INV-%')
                ->lockForUpdate()
                ->pluck('invoice_number')
                ->filter(fn ($inv) => preg_match('/^INV-(\d+)$/', $inv))
                ->map(fn ($inv) => (int) substr($inv, 4))
                ->max() ?? 0;

            $invoiceNumber = sprintf('INV-%04d', $lastInvoice + 1);

            return Order::create([
                'invoice_number' => $invoiceNumber,
                'customer_id'    => $validated['customer_id'],
                'staff_id'       => $staff->id,
                'staff_name'     => $staffNameInput,
                'service_id'     => $service->id,
                'weight_kg'      => $validated['weight_kg'],
                'total_price'    => $totalPrice,
                'laundry_status' => 'received',
                'payment_status' => $validated['payment_status'],
                'order_date'     => $validated['order_date'],
            ]);
        });

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                "Pesanan {$order->invoice_number} berhasil disimpan (Staff: {$staffNameInput}, Total: Rp "
                . number_format($totalPrice, 0, ',', '.')
                . ').'
            );
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'laundry_status' => ['required', 'in:' . implode(',', array_keys(Order::LAUNDRY_STATUSES))],
            'payment_status' => ['required', 'in:' . implode(',', array_keys(Order::PAYMENT_STATUSES))],
        ]);

        $orderMap    = Order::LAUNDRY_STATUS_ORDER;
        $currentRank = $orderMap[$order->laundry_status] ?? 0;
        $targetRank  = $orderMap[$validated['laundry_status']] ?? 0;

        if ($targetRank < $currentRank) {
            return back()->withErrors([
                'laundry_status' => "Status cucian {$order->invoice_number} tidak boleh mundur dari {$order->laundry_status_label}.",
            ]);
        }

        if ($order->payment_status === 'paid' && $validated['payment_status'] === 'unpaid') {
            return back()->withErrors([
                'payment_status' => "Status pembayaran {$order->invoice_number} sudah Lunas dan tidak bisa dikembalikan menjadi Belum Lunas.",
            ]);
        }

        $order->update([
            'laundry_status' => $validated['laundry_status'],
            'payment_status' => $validated['payment_status'],
        ]);

        return redirect()
            ->route('orders.index')
            ->with('success', "Status pesanan {$order->invoice_number} berhasil diperbarui.");
    }

    public function receipt(Order $order): View
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'customer' || (int) $order->customer_id !== (int) $user->id) {
            abort(403);
        }

        if ($order->payment_status !== 'paid') {
            abort(403, 'Struk hanya tersedia untuk pesanan yang sudah lunas.');
        }

        $order->load(['customer', 'staff', 'service']);

        return view('orders.receipt', compact('order'));
    }
}