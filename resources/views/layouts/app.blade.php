<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Pengarsipan Surat Elektronik Terpadu Pemerintahan Desa Digital">
    <title>@yield('title', 'Dashboard') — Desa Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">🏛</div>
            <div class="brand-text">
                <h1>Desa Digital</h1>
                <p>Arsip Surat</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⊞</span>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="{{ route('surat_masuk.index') }}" class="sidebar-nav-item {{ request()->routeIs('surat_masuk.*') ? 'active' : '' }}">
                <span class="nav-icon">📥</span>
                <span class="nav-text">Surat Masuk</span>
            </a>
            <a href="{{ route('surat_keluar.index') }}" class="sidebar-nav-item {{ request()->routeIs('surat_keluar.*') ? 'active' : '' }}">
                <span class="nav-icon">📤</span>
                <span class="nav-text">Surat Keluar</span>
            </a>
            <a href="{{ route('kategori.index') }}" class="sidebar-nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <span class="nav-icon">🗂</span>
                <span class="nav-text">Kategori</span>
            </a>
            <a href="{{ route('disposisi.index') }}" class="sidebar-nav-item {{ request()->routeIs('disposisi.*') ? 'active' : '' }}">
                <span class="nav-icon">✅</span>
                <span class="nav-text">Disposisi</span>
            </a>
            <a href="{{ route('pengaturan.users') }}" class="sidebar-nav-item {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                <span class="nav-icon">⚙</span>
                <span class="nav-text">Pengaturan</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('surat_masuk.create') }}" class="btn-new-surat">
                <span>+</span>
                <span>Surat Baru</span>
            </a>
            <div class="sidebar-user">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <h4>{{ auth()->user()->name }}</h4>
                    <p>{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="main-wrapper">
        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-search">
                <span class="search-icon">🔍</span>
                <form action="{{ route('surat_masuk.index') }}" method="GET">
                    <input type="text" name="search" placeholder="Cari surat atau nomor agenda..." value="{{ request('search') }}">
                </form>
            </div>
            <div class="topbar-actions">
                <button class="topbar-icon-btn" id="notifBtn" title="Notifikasi">
                    🔔
                    <span class="badge">3</span>
                </button>
                <button class="topbar-icon-btn" title="Bantuan">❓</button>
                <div class="topbar-user">
                    <div class="user-info-top">
                        <h4>{{ auth()->user()->name }}</h4>
                        <p>{{ auth()->user()->role }}</p>
                    </div>
                    <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" title="Logout" style="background:none;border:none;cursor:pointer;font-size:16px;padding:0 4px;" title="Keluar">🚪</button>
                    </form>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success">
                    <span>✅</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <span>❌</span> {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

{{-- MODAL PLACEHOLDER --}}
@stack('modals')

<script>
// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity 0.5s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 500);
    });
}, 4000);
</script>
@stack('scripts')
</body>
</html>
