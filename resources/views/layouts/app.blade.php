<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'StokBot') - StokBot</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230A0F24'/%3E%3Crect x='14' y='18' width='36' height='28' rx='6' fill='none' stroke='%2322D3EE' stroke-width='4'/%3E%3Ccircle cx='24' cy='32' r='3.5' fill='%2322D3EE'/%3E%3Ccircle cx='40' cy='32' r='3.5' fill='%2322D3EE'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/stokbot.css') }}">
</head>
<body>
<header class="top">
    <a class="brand" href="{{ route('dashboard') }}" aria-label="StokBot - beranda">@include('partials.mascot', ['size' => 38])<b>STOK<span>BOT</span></b></a>
    <nav class="nav" aria-label="Menu utama">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Asisten</a>
        <a href="{{ route('stok.index') }}" class="{{ request()->routeIs('stok.*') ? 'on' : '' }}">Stok</a>
        <a href="{{ route('kedaluwarsa.index') }}" class="{{ request()->routeIs('kedaluwarsa.*') ? 'on' : '' }}">Kedaluwarsa</a>
        <a href="{{ route('pergerakan.index') }}" class="{{ request()->routeIs('pergerakan.*') ? 'on' : '' }}">Masuk-Keluar</a>
        <a href="{{ route('opname.index') }}" class="{{ request()->routeIs('opname.*') ? 'on' : '' }}">Opname</a>
        <a href="{{ route('po.index') }}" class="{{ request()->routeIs('po.*') ? 'on' : '' }}">PO</a>
        @can('admin')
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'on' : '' }}">Laporan</a>
            <details><summary>Kelola</summary><div class="drop">
                <a href="{{ route('supplier.index') }}">Supplier</a><a href="{{ route('pengguna.index') }}">Pengguna</a><a href="{{ route('log.index') }}">Log Aktivitas</a>
            </div></details>
        @endcan
    </nav>
    <div class="top-r">
        <a class="bell" href="{{ route('stok.index', ['status' => 'rendah']) }}" title="{{ $bell }} peringatan stok dan kedaluwarsa" aria-label="{{ $bell }} peringatan">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
            @if ($bell > 0)<i>{{ $bell }}</i>@endif
        </a>
        <details class="user"><summary><span class="av">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span class="nm">{{ auth()->user()->name }}</span></summary>
            <div class="drop"><div class="small muted" style="padding:8px 12px">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Petugas gudang' }}</div>
                <a href="{{ route('account.password') }}">Ganti password</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></div></details>
    </div>
</header>
@yield('ticker')
<main class="page">
    @include('partials.alerts')
    @yield('content')
</main>
<div id="toasts" aria-live="polite"></div>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
