@extends('layouts.app')

@section('content')
<section class="berita-hero">
    <nav class="navbar dark-navbar">
        <a href="{{ route('home') }}" class="logo">{{ $websiteSetting?->navbar_brand ?? 'TASTY FOOD' }}</a>
        <div class="nav-menu">
            <a href="{{ route('home') }}">{{ $websiteSetting?->nav_home ?? 'HOME' }}</a>
            <a href="{{ route('tentang') }}">{{ $websiteSetting?->nav_tentang ?? 'TENTANG' }}</a>
            <a href="{{ route('berita') }}">{{ $websiteSetting?->nav_berita ?? 'BERITA' }}</a>
            <a href="{{ route('galeri') }}">{{ $websiteSetting?->nav_galeri ?? 'GALERI' }}</a>
            <a href="{{ route('kontak') }}">{{ $websiteSetting?->nav_kontak ?? 'KONTAK' }}</a>
        </div>
    </nav>
    <div class="berita-hero-content"><h1>BERITA KAMI</h1></div>
</section>

@if($berita->isNotEmpty())
@php($beritaUtama = $berita->first())
<section class="featured-news">
    <div class="featured-image">
        <img src="{{ asset('storage/'.$beritaUtama->gambar) }}" alt="{{ $beritaUtama->judul }}">
    </div>
    <div class="featured-content">
        <h2>{{ $beritaUtama->judul }}</h2>
        <p>{{ \Illuminate\Support\Str::limit($beritaUtama->isi, 350) }}</p>
       

    <a href="{{ route('berita.show', $beritaUtama->id) }}" class="featured-button">
    BACA SELENGKAPNYA
</a>

    </div>
</section>
@endif

<section class="other-news">
    <div class="news-container">
        <h2>BERITA LAINNYA</h2>
        <div class="news-grid">
            @forelse($berita->skip(1) as $item)
            <div class="news-card">
                <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}">
                <div class="news-card-content">
                    <h3>{{ $item->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->isi, 180) }}</p>
                    <div class="news-card-bottom">
    <a href="{{ route('berita.show', $item->id) }}">
        Baca selengkapnya
    </a>
    <span>•••</span>
</div>
                </div>
            </div>
            @empty
            <p>Belum ada berita lainnya.</p>
            @endforelse
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <h2>{{ $websiteSetting?->footer_title ?? 'Tasty Food' }}</h2>
            <p>
                {{ $websiteSetting?->footer_description ?? 'Menyajikan makanan khas indonesia yang autemtik dengan cita rasa terbaik.' }}
            </p>
            <div class="social-icons">
                <a href="#"><img src="{{ asset('assets/001-facebook@2x.png') }}" alt="Facebook"></a>
                <a href="#"><img src="{{ asset('assets/002-twitter.png') }}" alt="Twitter"></a>
            </div>
        </div>
        <div class="footer-column">
            <h3>Useful links</h3>
            <a href="{{ route('berita') }}">Blog</a>
            <a href="#">Hewan</a>
            <a href="#">Galeri</a>
            <a href="#">Testimonial</a>
        </div>
        <div class="footer-column">
            <h3>Privacy</h3>
            <a href="#">Karir</a>
            <a href="#">Tentang Kami</a>
            <a href="#">Kontak Kami</a>
            <a href="#">Servis</a>
        </div>
        <div class="footer-column contact-info">
            <h3>Contact Info</h3>
            <p><img src="{{ asset('assets/Group 66@2x.png') }}" alt="Email"> {{ $websiteSetting?->footer_email ?? 'tastyfood@gmail.com' }}</p>
            <p><img src="{{ asset('assets/Group 67@2x.png') }}" alt="Phone"> {{ $websiteSetting?->footer_phone ?? '+62 812 3456 7890' }}</p>
            <p><img src="{{ asset('assets/Group 68@2x.png') }}" alt="Location"> {{ $websiteSetting?->footer_address ?? 'Kota Bandung, Jawa Barat' }}</p>
        </div>
    </div>
    <div class="footer-login">
    <a href="{{ route('login') }}">LOGIN ADMIN</a>
</div>

<div class="footer-bottom">
    {{ $websiteSetting?->footer_copyright ?? 'Copyright ©2026 Tasty Food All Rights Reserved' }}
</div>
</footer>
@endsection
