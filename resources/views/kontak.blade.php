@extends('layouts.app')

@section('title','Kontak Kami - Tasty Food')

@push('styles')

<link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
@endpush

@section('content')

<section class="kontak-hero">
    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">{{ $websiteSetting?->navbar_brand ?? 'TASTY FOOD' }}</a>
        <div class="nav-menu">
            <a href="{{ route('home') }}">{{ $websiteSetting?->nav_home ?? 'HOME' }}</a>
            <a href="{{ route('tentang') }}">{{ $websiteSetting?->nav_tentang ?? 'TENTANG' }}</a>
            <a href="{{ route('berita') }}">{{ $websiteSetting?->nav_berita ?? 'BERITA' }}</a>
            <a href="{{ route('galeri') }}">{{ $websiteSetting?->nav_galeri ?? 'GALERI' }}</a>
            <a href="{{ route('kontak') }}">{{ $websiteSetting?->nav_kontak ?? 'KONTAK' }}</a>
        </div>
    </nav>
<div class="kontak-hero-content">
    <h1>KONTAK KAMI</h1>
</div>

</section>

<section class="contact-section">
    <div class="contact-container">
        <h2>KONTAK KAMI</h2>
    <form action="{{ route('kontak.store') }}" method="POST">
        @csrf

        <div class="form-fields">
            <div class="left-fields">
                <input type="text" name="subjek" placeholder="Subject" value="{{ old('subjek') }}" required>
                <input type="text" name="nama" placeholder="Name" value="{{ old('nama') }}" required>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            </div>

            <div class="right-field">
                <textarea name="pesan" placeholder="Message" required>{{ old('pesan') }}</textarea>
            </div>
        </div>

        @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <button type="submit">KIRIM</button>
    </form>

    @if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
    @endif

    <div class="contact-info">
        <div class="contact-info-item">
            <div class="contact-icon">
                <img src="{{ asset('assets/Group 66@2x.png') }}" alt="Email">
            </div>
            <h3>EMAIL</h3>
            <p>{{ $kontak->email ?? '-' }}</p>
        </div>

        <div class="contact-info-item">
            <div class="contact-icon">
                <img src="{{ asset('assets/Group 67@2x.png') }}" alt="Phone">
            </div>
            <h3>PHONE</h3>
            <p>{{ $kontak->telepon ?? '-' }}</p>
        </div>

        <div class="contact-info-item">
            <div class="contact-icon">
                <img src="{{ asset('assets/Group 68@2x.png') }}" alt="Location">
            </div>
            <h3>LOCATION</h3>
            <p>{{ $kontak->alamat ?? '-' }}</p>
        </div>
    </div>
</div>

</section>

<section class="map-section">
    <div class="map-container">
        @if($kontak && $kontak->maps)
            {!! $kontak->maps !!}
        @else
            <div class="map-empty">
                <p>Lokasi Google Maps belum tersedia.</p>
            </div>
        @endif
    </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <h2>{{ $websiteSetting?->footer_title ?? 'TASTY FOOD' }}</h2>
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

    <div class="contact-footer">
        <h3>Contact Info</h3>

        <p class="contact-row">
            <img src="{{ asset('assets/Group 66@2x.png') }}" alt="Email">
            <span>{{ $websiteSetting?->footer_email ?? $kontak->email ?? '-' }}</span>
        </p>

        <p class="contact-row">
            <img src="{{ asset('assets/Group 67@2x.png') }}" alt="Phone">
            <span>{{ $websiteSetting?->footer_phone ?? $kontak->telepon ?? '-' }}</span>
        </p>

        <p class="contact-row">
            <img src="{{ asset('assets/Group 68@2x.png') }}" alt="Location">
            <span>{{ $websiteSetting?->footer_address ?? $kontak->alamat ?? '-' }}</span>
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
