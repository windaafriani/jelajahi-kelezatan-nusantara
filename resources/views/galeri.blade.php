@extends('layouts.app')

@section('content')

<header class="galeri-hero">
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
<div class="hero-title">
    <h1>GALERI KAMI</h1>
</div>
</header>
<section class="gallery-section">
    <div class="gallery-title">
        <p>Kelezatan Nusantara</p>
        <h2>MENU PILIHAN TASTY FOOD</h2>
    </div>
@if($galeri->isNotEmpty())
<div class="slider">
    <button class="slider-btn prev" onclick="previousSlide()">❮</button>
    <img id="sliderImage" src="{{ asset('storage/'.$galeri->first()->gambar) }}" alt="{{ $galeri->first()->judul }}">
    <button class="slider-btn next" onclick="nextSlide()">❯</button>
</div>
@else
<div class="slider-empty">
    <p>Belum ada galeri untuk ditampilkan.</p>
</div>
@endif

<div class="gallery-grid">
    @forelse($galeri as $item)
    <div class="gallery-item">
        <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}">
    </div>
    @empty
    <p>Belum ada galeri untuk ditampilkan.</p>
    @endforelse
</div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <h2>{{ $websiteSetting?->footer_title ?? 'Tasty Food' }}</h2>
            <p>
                {{ $websiteSetting?->footer_description ?? 'Menyajikan makanan khas Indonesia yang autentik dengan cita rasa terbaik.' }}
            </p>
        <div class="footer-social">
            <a href="#">
                <img src="{{ asset('assets/001-facebook@2x.png') }}" alt="Facebook">
            </a>
            <a href="#">
                <img src="{{ asset('assets/002-twitter@2x.png') }}" alt="Twitter">
            </a>
        </div>
    </div>

    <div class="footer-column">
        <h3>Useful links</h3>
        <a href="{{ route('berita') }}">Blog</a>
        <a href="#">Hewan</a>
        <a href="{{ route('galeri') }}">Galeri</a>
        <a href="#">Testimonial</a>
    </div>

    <div class="footer-column">
        <h3>Privacy</h3>
        <a href="#">Karir</a>
        <a href="{{ route('tentang') }}">Tentang Kami</a>
        <a href="{{ route('kontak') }}">Kontak Kami</a>
        <a href="#">Servis</a>
    </div>

    <div class="footer-column contact-info">
        <h3>Contact Info</h3>

        <p>
            <img src="{{ asset('assets/Group 66@2x.png') }}" alt="Email">
            {{ $websiteSetting?->footer_email ?? 'tastyfood@gmail.com' }}
        </p>

        <p>
            <img src="{{ asset('assets/Group 67@2x.png') }}" alt="Phone">
            {{ $websiteSetting?->footer_phone ?? '+62 812 3456 7890' }}
        </p>

        <p>
            <img src="{{ asset('assets/Group 68@2x.png') }}" alt="Location">
            {{ $websiteSetting?->footer_address ?? 'Kota Bandung, Jawa Barat' }}
        </p>
    </div>
</div>

<div class="footer-login">
    <a href="{{ route('login') }}">LOGIN ADMIN</a>
</div>

<div class="footer-bottom">
    {{ $websiteSetting?->footer_copyright ?? 'Copyright ©2026 Tasty Food All Rights Reserved' }}
</div>
</footer>

<script>
const sliderItems = @json($galeri->map(fn ($item) => ['src' => asset('storage/'.$item->gambar), 'alt' => $item->judul])->values());
let currentSlide = 0;
const sliderImage = document.getElementById('sliderImage');

function showSlide(index) {
    if (!sliderItems.length || !sliderImage) return;

    if (index >= sliderItems.length) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = sliderItems.length - 1;
    } else {
        currentSlide = index;
    }

    sliderImage.src = sliderItems[currentSlide].src;
    sliderImage.alt = sliderItems[currentSlide].alt;
}

function nextSlide() {
    showSlide(currentSlide + 1);
}

function previousSlide() {
    showSlide(currentSlide - 1);
}

if (sliderItems.length > 1 && sliderImage) {
    // Ganti gambar otomatis setiap 3 detik, termasuk saat kursor berada di atas slider.
    window.setInterval(nextSlide, 3000);
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.querySelector(".galeri-hero .navbar");

    window.addEventListener("scroll", function () {
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });
});
</script>
</html>
