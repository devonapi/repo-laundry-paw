<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $order->invoice_number }} - Reap Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4">
    <div class="max-w-lg mx-auto">
        <div class="no-print flex items-center justify-between gap-3 mb-4">
            <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Kembali ke Dashboard
            </a>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
                Cetak Struk
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
            <div class="border-b border-dashed border-slate-300 pb-4 flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">Reap Laundry</h1>
                    <p class="text-xs text-slate-500">Invoice: <strong class="text-slate-800">{{ $order->invoice_number }}</strong></p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    {{ $order->payment_status_label }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Tanggal Pesanan</p>
                    <p class="font-medium text-slate-900">{{ optional($order->order_date)->format('d/m/Y') ?? $order->created_at?->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Pelanggan</p>
                    <p class="font-medium text-slate-900">{{ $order->customer?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Staff yang Melayani</p>
                    <p class="font-medium text-slate-900">{{ $order->staff_display_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Status Cucian</p>
                    <p class="font-medium text-slate-900">{{ $order->laundry_status_label }}</p>
                </div>
            </div>

            <div class="border-t border-b border-slate-200 py-4 space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Layanan</span>
                    <span class="font-semibold text-slate-900">{{ $order->service?->name ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Berat Cucian</span>
                    <span class="font-medium text-slate-900">{{ number_format((float) $order->weight_kg, 2, ',', '.') }} kg</span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <span class="font-semibold text-slate-800">Total Bayar</span>
                    <span class="text-lg font-bold text-slate-900">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <p class="text-center text-xs text-slate-500">Terima kasih telah menggunakan layanan Reap Laundry.</p>
        </div>
    </div>
</body>
</html>