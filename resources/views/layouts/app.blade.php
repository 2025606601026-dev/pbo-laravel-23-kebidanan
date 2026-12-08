<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BidanCare') · BidanCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">B</span><span>BidanCare<small>LAYANAN KEBIDANAN</small></span></a>
        <div class="nav-caption">MENU UTAMA</div>
        <nav class="side-nav">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>⌂</span>Ringkasan</a>
            <a class="{{ request()->routeIs('mothers.*') ? 'active' : '' }}" href="{{ route('mothers.index') }}"><span>♡</span>Data Ibu</a>
            <a class="{{ request()->routeIs('records.*') && request()->route('type') === 'visits' ? 'active' : '' }}" href="{{ route('records.index', 'visits') }}"><span>⌁</span>Pemeriksaan</a>
            <a class="{{ request()->routeIs('records.*') && request()->route('type') === 'immunizations' ? 'active' : '' }}" href="{{ route('records.index', 'immunizations') }}"><span>✳</span>Imunisasi</a>
            <a class="{{ request()->routeIs('records.*') && request()->route('type') === 'appointments' ? 'active' : '' }}" href="{{ route('records.index', 'appointments') }}"><span>◷</span>Jadwal kunjungan</a>
            <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><span>▤</span>Laporan</a>
            <a class="{{ request()->routeIs('records.*') && request()->route('type') === 'visits' ? 'active' : '' }}" href="{{ route('records.index', 'visits') }}"><span>⌁</span>Pemeriksaan</a>
            <a class="{{ request()->routeIs('records.*') && request()->route('type') === 'immunizations' ? 'active' : '' }}" href="{{ route('records.index', 'immunizations') }}"><span>✳</span>Imunisasi</a>
            <a class="{{ request()->routeIs('records.*') && request()->route('type') === 'appointments' ? 'active' : '' }}" href="{{ route('records.index', 'appointments') }}"><span>◷</span>Jadwal kunjungan</a>
        </nav>
        <div class="sidebar-note"><div class="note-icon">✳</div><strong>Rawat dengan perhatian</strong><p>Catatan yang baik membantu pelayanan ibu menjadi lebih terarah.</p></div>
        <div class="sidebar-profile"><div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div class="profile-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Bidan' }}</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" title="Keluar" aria-label="Keluar">↗</button></form></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div><div class="eyebrow">PELAYANAN KESEHATAN IBU</div><strong>@yield('heading', 'Selamat datang')</strong></div><div class="top-date">{{ now()->translatedFormat('l, d F Y') }}</div></header>
        <section class="page-content">
            @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
            @yield('content')
        </section>
        <footer class="footer">BidanCare <span>•</span> Sistem Pelayanan Kebidanan</footer>
    </main>
</div>
</body>
</html>
