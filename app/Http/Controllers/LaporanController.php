<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function mapLaundryStatus(string $status): string
    {
        return match ($status) {
            'received'  => 'Diterima',
            'washing'   => 'Dicuci',
            'drying'    => 'Dikeringkan',
            'ironing'   => 'Disetrika',
            'packing'   => 'Dikemas',
            'done'      => 'Selesai',
            'picked_up' => 'Sudah Diambil',
            default     => $status,
        };
    }

    private function mapPaymentStatus(string $status): string
    {
        return $status === 'paid' ? 'Lunas' : 'Belum Lunas';
    }

    private function getPopularServices(?string $startDate = null, ?string $endDate = null)
    {
        return Order::query()
            ->join('services', 'orders.service_id', '=', 'services.id')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.order_date', [$startDate, $endDate]);
            })
            ->select(
                'services.name as service_name',
                DB::raw('COUNT(orders.id) as total_orders'),
                DB::raw('COALESCE(SUM(orders.weight_kg), 0) as total_weight')
            )
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total_orders')
            ->get();
    }

    public function dashboard(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        $baseQuery = Order::query()->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
            $q->whereBetween('order_date', [$startDate, $endDate]);
        });

        $totalPesanan       = (clone $baseQuery)->count();
        $pesananProses      = (clone $baseQuery)->whereIn('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing'])->count();
        $pesananSelesai     = (clone $baseQuery)->whereIn('laundry_status', ['done', 'picked_up'])->count();
        $totalPendapatan    = (clone $baseQuery)->where('payment_status', 'paid')->sum('total_price');
        $tagihanBelumLunas  = (clone $baseQuery)->where('payment_status', 'unpaid')->sum('total_price');
        $totalPelanggan     = User::where('role', 'customer')->count();

        $pesananTerbaru = (clone $baseQuery)
            ->with(['customer', 'service', 'staff'])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $popularServices = $this->getPopularServices($startDate, $endDate);

        return view('laporan.dashboard', compact(
            'totalPesanan',
            'pesananProses',
            'pesananSelesai',
            'totalPendapatan',
            'tagihanBelumLunas',
            'totalPelanggan',
            'pesananTerbaru',
            'popularServices',
            'startDate',
            'endDate'
        ));
    }

    public function mingguan(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date', Carbon::now()->subDays(6)->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->toDateString());

        $orders = Order::with(['customer', 'service', 'staff'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->get();

        $totalOmzetLunas  = $orders->where('payment_status', 'paid')->sum('total_price');
        $totalBelumLunas = $orders->where('payment_status', 'unpaid')->sum('total_price');
        $totalBerat       = $orders->sum('weight_kg');

        return view('laporan.mingguan', compact(
            'orders',
            'startDate',
            'endDate',
            'totalOmzetLunas',
            'totalBelumLunas',
            'totalBerat'
        ));
    }

    public function exportCsv(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(6)->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->toDateString());

        $orders = Order::with(['customer', 'service', 'staff'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderBy('order_date')
            ->get();

        $fileName = "laporan-laundry-{$startDate}-sd-{$endDate}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No Invoice',
                'Tanggal Masuk',
                'Nama Pelanggan',
                'Staff Pelayan',
                'Layanan',
                'Berat (Kg)',
                'Total Harga (Rp)',
                'Status Cucian',
                'Status Pembayaran',
            ]);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->invoice_number,
                    optional($order->order_date)->format('Y-m-d') ?? (string) $order->order_date,
                    $order->customer->name ?? '-',
                    $order->staff_display_name,
                    $order->service->name ?? '-',
                    $order->weight_kg,
                    $order->total_price,
                    $this->mapLaundryStatus($order->laundry_status),
                    $this->mapPaymentStatus($order->payment_status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(6)->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->toDateString());

        $orders = Order::with(['customer', 'service', 'staff'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderBy('order_date')
            ->get();

        $totalOmzetLunas  = $orders->where('payment_status', 'paid')->sum('total_price');
        $totalBelumLunas = $orders->where('payment_status', 'unpaid')->sum('total_price');
        $totalBerat       = $orders->sum('weight_kg');

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'orders',
            'startDate',
            'endDate',
            'totalOmzetLunas',
            'totalBelumLunas',
            'totalBerat'
        ));

        return $pdf->download("laporan-laundry-{$startDate}-sd-{$endDate}.pdf");
    }

    public function staffDashboard(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        $baseQuery = Order::query()->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
            $q->whereBetween('order_date', [$startDate, $endDate]);
        });

        $activeOrdersCount    = (clone $baseQuery)->whereIn('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing'])->count();
        $completedOrdersCount = (clone $baseQuery)->whereIn('laundry_status', ['done', 'picked_up'])->count();
        $unpaidOrdersCount    = (clone $baseQuery)->where('payment_status', 'unpaid')->count();

        $recentOrders = (clone $baseQuery)
            ->with(['customer', 'service', 'staff'])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $overdueOrders = Order::with(['customer', 'service', 'staff'])
            ->whereNotIn('laundry_status', ['done', 'picked_up'])
            ->get()
            ->filter(fn (Order $order) => $order->isOverdue())
            ->values();

        $popularServices = $this->getPopularServices($startDate, $endDate);

        return view('dashboards.staff', compact(
            'activeOrdersCount',
            'completedOrdersCount',
            'unpaidOrdersCount',
            'recentOrders',
            'overdueOrders',
            'popularServices',
            'startDate',
            'endDate'
        ));
    }

    public function customerDashboard(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $user      = $request->user();
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        $baseQuery = Order::with(['service', 'staff'])
            ->where('customer_id', $user->id);

        $allOrders         = (clone $baseQuery)->get();
        $totalPesanan      = $allOrders->count();
        $pesananSelesai     = $allOrders->whereIn('laundry_status', ['done', 'picked_up'])->count();
        $tagihanBelumLunas = $allOrders->where('payment_status', 'unpaid')->sum('total_price');

        $orders = (clone $baseQuery)
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('order_date', [$startDate, $endDate]))
            ->when($startDate && ! $endDate, fn ($q) => $q->whereDate('order_date', '>=', $startDate))
            ->when(! $startDate && $endDate, fn ($q) => $q->whereDate('order_date', '<=', $endDate))
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->get();

        return view('dashboards.customer', compact(
            'orders',
            'totalPesanan',
            'pesananSelesai',
            'tagihanBelumLunas',
            'startDate',
            'endDate'
        ));
    }
}