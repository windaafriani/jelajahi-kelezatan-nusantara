<aside class="sidebar">

    <div class="sidebar-brand">
        <h2>Tasty Food</h2>
        <span>ADMIN PANEL</span>
    </div>

    <div class="sidebar-menu">
        <p class="sidebar-title">MENU UTAMA</p>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.tentang.index') }}"
           class="{{ request()->routeIs('admin.tentang.*') ? 'active' : '' }}">
            <i class="fas fa-info-circle"></i>
            <span>Tentang</span>
        </a>

        <a href="{{ route('admin.berita.index') }}"
           class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i>
            <span>Berita</span>
        </a>

        <a href="{{ route('admin.galeri.index') }}"
           class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
            <i class="fas fa-image"></i>
            <span>Galeri</span>
        </a>

        <a href="{{ route('admin.kontak.index') }}"
           class="{{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">
            <i class="fas fa-address-book"></i>
            <span>Kontak</span>
        </a>

        <a href="{{ route('admin.pesan.index') }}"
           class="{{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i>
            <span>Pesan Masuk</span>
        </a>

        <a href="{{ route('admin.website-settings.index') }}"
           class="{{ request()->routeIs('admin.website-settings.*') ? 'active' : '' }}">
            <i class="fas fa-gear"></i>
            <span>Setting Website</span>
        </a>

        <a href="{{ route('admin.profile') }}"
           class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <i class="fas fa-user"></i>
            <span>Profil Saya</span>
        </a>
    </div>

    <div class="sidebar-logout">
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
            <i class="fas fa-globe"></i>
            <span>Lihat Website</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>
