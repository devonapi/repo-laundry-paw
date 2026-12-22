<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

    public function dashboard()
    {
        $role = auth()->user()->role;

        if ($role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        if ($role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        if ($role !== 'owner') {
            abort(403, 'Kamu tidak punya akses ke halaman ini.');
        }

        $totalPesanan = Order::count();
        $pesananProses = Order::whereIn('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing'])->count();
        $pesananSelesai = Order::whereIn('laundry_status', ['done', 'picked_up'])->count();
        $totalPendapatan = Order::where('payment_status', 'paid')->sum('total_price');
        $tagihanBelumLunas = Order::where('payment_status', 'unpaid')->sum('total_price');
        $totalPelanggan = User::where('role', 'customer')->count();

        $pesananTerbaru = Order::with(['customer', 'service'])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('laporan.dashboard', compact(
            'totalPesanan',
            'pesananProses',
            'pesananSelesai',
            'totalPendapatan',
            'tagihanBelumLunas',
            'totalPelanggan',
            'pesananTerbaru'
        ));
    }

    public function mingguan(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date', Carbon::now()->subDays(6)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $orders = Order::with(['customer', 'service'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->get();

        $totalOmzetLunas = $orders->where('payment_status', 'paid')->sum('total_price');
        $totalBelumLunas = $orders->where('payment_status', 'unpaid')->sum('total_price');
        $totalBerat = $orders->sum('weight_kg');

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
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $orders = Order::with(['customer', 'service'])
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
            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No Invoice',
                'Tanggal Masuk',
                'Nama Pelanggan',
                'Layanan',
                'Berat (Kg)',
                'Total Harga (Rp)',
                'Status Cucian',
                'Status Pembayaran',
            ]);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->invoice_number,
                    $order->order_date,
                    $order->customer->name ?? '-',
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
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $orders = Order::with(['customer', 'service'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderBy('order_date')
            ->get();

        $totalOmzetLunas = $orders->where('payment_status', 'paid')->sum('total_price');
        $totalBelumLunas = $orders->where('payment_status', 'unpaid')->sum('total_price');
        $totalBerat = $orders->sum('weight_kg');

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

    public function staffDashboard()
    {
        $pesananProses = Order::whereIn('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing'])->count();
        $pesananSelesai = Order::whereIn('laundry_status', ['done', 'picked_up'])->count();
        $belumLunas = Order::where('payment_status', 'unpaid')->count();

        $antrianPesanan = Order::with(['customer', 'service'])
            ->whereIn('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing'])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('laporan.staff-dashboard', compact(
            'pesananProses',
            'pesananSelesai',
            'belumLunas',
            'antrianPesanan'
        ));
    }

    public function customerDashboard(Request $request)
    {
        $user = $request->user();

        $pesananSaya = Order::with(['service'])
            ->where('customer_id', $user->id)
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->get();

        $totalPesanan = $pesananSaya->count();
        $sedangDiproses = $pesananSaya->whereIn('laundry_status', ['received', 'washing', 'drying', 'ironing', 'packing'])->count();
        $tagihanBelumLunas = $pesananSaya->where('payment_status', 'unpaid')->sum('total_price');

        return view('laporan.customer-dashboard', compact(
            'pesananSaya',
            'totalPesanan',
            'sedangDiproses',
            'tagihanBelumLunas'
        ));
    }
}