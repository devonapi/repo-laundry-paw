<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Reap Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body.reap-auth-bg {
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 12%, rgba(14, 165, 233, 0.22), transparent 36%),
                radial-gradient(circle at 88% 82%, rgba(20, 184, 166, 0.18), transparent 40%),
                linear-gradient(160deg, #e0f2fe 0%, #eff6ff 52%, #ecfdf5 100%);
        }
        .auth-shell {
            max-width: 920px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            box-shadow: 0 1.25rem 2.75rem rgba(15, 23, 42, 0.14);
        }
        .auth-brand {
            background: linear-gradient(135deg, #0f172a 0%, #172554 58%, #115e59 100%);
            color: #f8fafc;
        }
        .auth-pill {
            background-color: rgba(56, 189, 248, 0.18);
            color: #e0f2fe;
            border: 1px solid rgba(125, 211, 252, 0.45);
        }
        .auth-form-panel {
            background-color: #ffffff;
        }
        .form-control:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 0.2rem rgba(2, 132, 199, 0.16);
        }
    </style>
</head>
<body class="reap-auth-bg d-flex align-items-center py-4 px-3">

<div class="container">
    <div class="row justify-content-center">
        <div class="auth-shell row g-0">
            <div class="col-lg-5 auth-brand p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge rounded-pill px-3 py-2 mb-3 auth-pill">
                        Reap Laundry System
                    </span>
                    <h1 class="h3 fw-bold text-white mb-3">Masuk ke Panel Operasional</h1>
                    <p class="small text-light text-opacity-90 lh-lg mb-4">
                        Kelola pesanan cucian, update status 7 tahap, pantau pembayaran, dan cetak struk lunas dalam satu dashboard sesuai role akun kamu.
                    </p>
                </div>

                <div class="border-top border-white border-opacity-15 pt-3 small text-light text-opacity-75">
                    <div class="mb-2">Akses: Owner · Staff · Customer</div>
                    <a href="{{ route('welcome') }}" class="link-info text-decoration-none fw-semibold">
                        &larr; Kembali ke Halaman Utama
                    </a>
                </div>
            </div>

            <div class="col-lg-7 auth-form-panel p-4 p-md-5">
                <div class="mb-4">
                    <h2 class="h4 fw-bold text-dark mb-1">Login</h2>
                    <p class="text-secondary small mb-0">Masukkan email dan password akun kamu.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-dark">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control form-control-lg fs-6 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control form-control-lg fs-6 @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember"
                                id="remember"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingat saya
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>