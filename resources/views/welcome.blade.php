<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reap Laundry - Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body.reap-bg {
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 10%, rgba(14, 165, 233, 0.20), transparent 36%),
                radial-gradient(circle at 88% 18%, rgba(20, 184, 166, 0.16), transparent 38%),
                linear-gradient(160deg, #e0f2fe 0%, #eff6ff 52%, #ecfdf5 100%);
        }
        .hero-card {
            background: linear-gradient(135deg, #0f172a 0%, #172554 58%, #115e59 100%);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }
        .hero-pill {
            background-color: rgba(56, 189, 248, 0.18);
            color: #e0f2fe;
            border: 1px solid rgba(125, 211, 252, 0.45);
        }
        .calc-card {
            background-color: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
        }
        .calc-label {
            color: #334155 !important;
        }
        .glass-panel {
            background-color: rgba(255, 255, 255, 0.94);
            border: 1px solid #cbd5e1;
        }
        .service-card {
            background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid #bae6fd;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .service-card.express-card {
            background: linear-gradient(180deg, #ffffff 0%, #fffbeb 100%);
            border-color: #fde68a;
        }
        .service-card.super-card {
            background: linear-gradient(180deg, #ffffff 0%, #fff1f2 100%);
            border-color: #fecdd3;
        }
        .service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.85rem 1.6rem rgba(15, 23, 42, 0.12) !important;
        }
        .step-pill.active {
            background-color: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }
        .stage-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #1e293b;
        }
    </style>
</head>
<body class="reap-bg text-dark">
@include('partials.navbar')

<div class="container py-5">
    <div class="p-4 p-md-5 mb-4 rounded-4 shadow hero-card">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3 hero-pill">
                    Operasional Terukur &amp; Struk Digital
                </span>
                <h1 class="display-6 fw-bold mb-3 text-white">Reap Laundry</h1>
                <p class="fs-6 mb-4 lh-lg text-light text-opacity-90">
                    Sistem manajemen pesanan, status cucian &amp; pembayaran, pencatatan staf pelayan, cetak struk lunas, serta laporan operasional laundry dalam satu alur.
                </p>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    @auth
                        @if (auth()->user()->role === 'owner')
                            <a href="{{ route('dashboard') }}" class="btn btn-info text-slate-950 fw-semibold px-4 py-2">Buka Dashboard Owner</a>
                        @elseif (auth()->user()->role === 'staff')
                            <a href="{{ route('staff.dashboard') }}" class="btn btn-info text-slate-950 fw-semibold px-4 py-2">Buka Dashboard Staff</a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-info text-slate-950 fw-semibold px-4 py-2">Buka Dashboard Saya</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-info text-dark fw-semibold px-4 py-2">Login ke Sistem</a>
                    @endauth
                </div>

                <div class="row g-2 text-center small">
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-dark bg-opacity-50 border border-white border-opacity-20">
                            <div class="fw-bold text-white">7 Tahap</div>
                            <div class="text-light text-opacity-75">Tracking Cucian</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-dark bg-opacity-50 border border-white border-opacity-20">
                            <div class="fw-bold text-white">CSV &amp; PDF</div>
                            <div class="text-light text-opacity-75">Ekspor Laporan</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-dark bg-opacity-50 border border-white border-opacity-20">
                            <div class="fw-bold text-white">Struk Lunas</div>
                            <div class="text-light text-opacity-75">Siap Cetak</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5" id="kalkulator">
                <div class="card shadow rounded-4 calc-card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h2 class="h6 fw-bold mb-0 text-dark">Kalkulator Estimasi Cepat</h2>
                                <small class="calc-label">Simulasi biaya &amp; waktu selesai</small>
                            </div>
                            <span id="calcBadge" class="badge text-bg-dark rounded-pill px-3 py-2">48 Jam</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold calc-label">Pilih Layanan</label>
                            <div class="btn-group w-100" role="group" id="serviceGroup">
                                <button type="button" class="btn btn-sm btn-primary svc-btn" data-hours="48" data-rate="7000">Reguler</button>
                                <button type="button" class="btn btn-sm btn-outline-primary svc-btn" data-hours="24" data-rate="12000">Express</button>
                                <button type="button" class="btn btn-sm btn-outline-primary svc-btn" data-hours="6" data-rate="18000">Super</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <label for="weightRange" class="fw-semibold calc-label">Perkiraan Berat</label>
                                <span class="fw-bold text-dark"><span id="weightText">3,0</span> kg</span>
                            </div>
                            <input id="weightRange" type="range" class="form-range" min="1" max="20" step="0.5" value="3">
                        </div>

                        <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small calc-label">Estimasi Total</div>
                                <div id="totalPriceText" class="fs-4 fw-bold text-success">Rp 21.000</div>
                            </div>
                            <div class="text-end">
                                <div class="small calc-label">Perkiraan Selesai</div>
                                <div id="etaText" class="small fw-semibold text-dark">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 service-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title fw-bold mb-0 text-dark">Reguler</h5>
                        <span class="badge text-bg-info text-dark">48 Jam</span>
                    </div>
                    <p class="card-text text-secondary small mb-0">Estimasi 48 jam · Cuci lipat &amp; setrika harian.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 service-card express-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title fw-bold mb-0 text-dark">Express</h5>
                        <span class="badge text-bg-warning text-dark">24 Jam</span>
                    </div>
                    <p class="card-text text-secondary small mb-0">Estimasi 24 jam · Prioritas proses lebih cepat.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 service-card super-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title fw-bold mb-0 text-dark">Super Express</h5>
                        <span class="badge text-bg-danger">6 Jam</span>
                    </div>
                    <p class="card-text text-secondary small mb-0">Estimasi 6 jam · Untuk kebutuhan mendesak.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-4 glass-panel">
        <div class="card-body p-4">
            <div class="mb-3">
                <h2 class="h6 fw-bold mb-1 text-dark">Alur Proses Cucian Interaktif</h2>
                <small class="text-secondary">Klik tahap untuk melihat detail pengerjaan di operasional.</small>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3" id="stageList">
                @php
                    $stages = [
                        ['Diterima',      'Penimbangan berat, pengecekan noda, dan pencatatan staf pelayan pada invoice.'],
                        ['Dicuci',        'Pencucian dilakukan secara profesional menggunakan deterjen dan pengharum pilihan sesuai prioritas layanan.'],
                        ['Dikeringkan',   'Pengeringan terkontrol agar serat kain tetap awet dan tidak mudah menyusut.'],
                        ['Disetrika',     'Perapihan uap untuk hasil licin, rapi, dan siap pakai.'],
                        ['Dikemas',       'Pemeriksaan kualitas akhir lalu pengemasan rapi sebelum diserahkan.'],
                        ['Selesai',       'Cucian siap diambil; struk tersedia setelah pembayaran lunas.'],
                        ['Sudah Diambil', 'Transaksi tuntas dan tercatat pada rekap laporan operasional.'],
                    ];
                @endphp
                @foreach ($stages as $index => [$label, $desc])
                    <button type="button"
                        data-desc="{{ $desc }}"
                        class="btn btn-sm btn-outline-dark rounded-pill px-3 step-pill {{ $index === 0 ? 'active' : '' }}">
                        {{ $index + 1 }}. {{ $label }}
                    </button>
                @endforeach
            </div>

            <div id="stageDesc" class="p-3 rounded-3 stage-box small">
                Penimbangan berat, pengecekan noda, dan pencatatan staf pelayan pada invoice.
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script>
    (function () {
        const svcButtons = Array.from(document.querySelectorAll('.svc-btn'));
        const weightRange = document.getElementById('weightRange');
        const weightText = document.getElementById('weightText');
        const totalPriceText = document.getElementById('totalPriceText');
        const etaText = document.getElementById('etaText');
        const calcBadge = document.getElementById('calcBadge');

        let rate = 7000;
        let hours = 48;

        const formatRp = (val) => 'Rp ' + Math.round(val).toLocaleString('id-ID');

        function refreshCalc() {
            const kg = parseFloat(weightRange.value || '1');
            weightText.textContent = kg.toFixed(1).replace('.', ',');
            totalPriceText.textContent = formatRp(kg * rate);
            calcBadge.textContent = hours + ' Jam';

            const eta = new Date(Date.now() + hours * 3600 * 1000);
            etaText.textContent = eta.toLocaleString('id-ID', {
                day: '2-digit',
                month: 'short',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        svcButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                rate = Number(btn.dataset.rate);
                hours = Number(btn.dataset.hours);

                svcButtons.forEach((b) => {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-outline-primary');
                });
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-primary');
                refreshCalc();
            });
        });

        weightRange.addEventListener('input', refreshCalc);
        refreshCalc();

        const stepPills = Array.from(document.querySelectorAll('.step-pill'));
        const stageDesc = document.getElementById('stageDesc');
        stepPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                stepPills.forEach((p) => p.classList.remove('active'));
                pill.classList.add('active');
                stageDesc.textContent = pill.dataset.desc;
            });
        });
    })();
</script>
</body>
</html>