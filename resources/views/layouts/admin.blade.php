<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Admin Tasty Food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Tasty Food</h2>
            <span>ADMIN PANEL</span>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-title"></div>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.tentang.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.tentang.*') ? 'active' : '' }}">
                <i class="fas fa-circle-info"></i>
                <span>Tentang</span>
            </a>

            <a href="{{ route('admin.berita.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i>
                <span>Berita</span>
            </a>

            <a href="{{ route('admin.galeri.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <i class="fas fa-image"></i>
                <span>Galeri</span>
            </a>

            <a href="{{ route('admin.kontak.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">
                <i class="fas fa-address-book"></i>
                <span>Kontak</span>
            </a>

            <a href="{{ route('admin.pesan.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i>
                <span>Pesan Masuk</span>
            </a>

            <a href="{{ route('admin.website-settings.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.website-settings.*') ? 'active' : '' }}">
                <i class="fas fa-gear"></i>
                <span>Setting Website</span>
            </a>

           <a href="{{ route('admin.profile') }}" class="sidebar-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
    <i class="fas fa-user"></i>
    <span>Profil Saya</span>
</a>

        <div class="sidebar-bottom">
            <a href="{{ route('home') }}" class="sidebar-link" target="_blank" rel="noopener noreferrer">
                <i class="fas fa-globe"></i>
                <span>Lihat Website</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link logout-link">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <nav class="topbar">
            <div>
                <h5>@yield('title', 'Dashboard')</h5>
                <small>Admin Panel Tasty Food</small>
            </div>
        </nav>

        <section class="content-area">
            @yield('content')
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
