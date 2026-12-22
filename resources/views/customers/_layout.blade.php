<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Reap Laundry')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --rl-topbar: #0f172a;
            --rl-bg: #f1f5f9;
            --rl-font: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        html, body {
            font-family: var(--rl-font) !important;
            background-color: var(--rl-bg) !important;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        .navbar,
        .navbar.bg-dark,
        .navbar.bg-primary,
        nav.bg-slate-900 {
            background-color: var(--rl-topbar) !important;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.12);
        }

        .navbar .nav-link,
        .navbar .navbar-brand {
            font-size: 0.875rem;
        }

        .navbar .navbar-brand {
            font-size: 1.125rem;
            font-weight: 700;
            letter-spacing: -0.015em;
        }
    </style>
</head>
<body class="min-vh-100">
@include('partials.navbar')

<div class="container py-4">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>