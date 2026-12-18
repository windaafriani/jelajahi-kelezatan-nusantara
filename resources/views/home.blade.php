@extends('layouts.app')

@section('content')
<section class="hero">

     
    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo brand-lockup" aria-label="Jelajah Rasa">
            <span class="brand-kicker">JELAJAH</span>
            <span class="brand-name">RASA</span>
        </a>

        <div class="nav-menu">
            <a href="{{ route('home') }}">{{ $websiteSetting?->nav_home ?? 'HOME' }}</a>
            <a href="{{ route('tentang') }}">{{ $websiteSetting?->nav_tentang ?? 'TENTANG' }}</a>
            <a href="{{ route('berita') }}">{{ $websiteSetting?->nav_berita ?? 'BERITA' }}</a>
            <a href="{{ route('galeri') }}">{{ $websiteSetting?->nav_galeri ?? 'GALERI' }}</a>
            <a href="{{ route('kontak') }}">{{ $websiteSetting?->nav_kontak ?? 'KONTAK' }}</a>
        </div>
    </nav>

    <div class="hero-content">

        <div class="hero-text">
            <div class="line"></div>

            <h1>
                {{ $websiteSetting?->hero_title_top ?? 'NIKMATI' }} <br>
                <strong>{{ $websiteSetting?->hero_title_bottom ?? 'KELEZATAN NUSANTARA' }}</strong>
            </h1>

            <p>
                Tasty food menghadirkan cita rasa autentik masakan 
                indonesia yang kaya rempah dan budaya.
                makanan lezat. dan di buat  dengan bahan 
                berkualitas untuk pengalaman terbaik setiap hari
            </p>

            <a href="{{ route('tentang') }}" class="btn-black hero-about-button">
                TENTANG KAMI
            </a>

        </div>

        <div class="hero-image">
            <img src="{{ asset('assets/nasi-lemak-hero.png') }}" alt="Nasi lemak dengan lauk">
        </div>

    </div>

</section>

<section class="about-home">
    <h2>TENTANG KAMI</h2>

    <p>
        kami adalah restoran yang berkomitmen menyajikan masakan indonesia asli dengan cita rasa
        otentik dan bahan-bahan segar pilihan. setiap hidangan di racik oleh koki 
        berpengalaman dengan sentuhan tradisional dan penyajian modern.
        kami percaya makanan enak adalah awal dari hidup yang sehat dan bahagia.
    </p>

    <hr class="line-short">
</section>

<section class="food-section">

    <div class="food-container">

        <div class="food-card">
            <img src="{{ asset('assets/Nasi goreng.jpeg') }}" alt="Menu">
            <h3>NASI GORENG</h3>
            <p>
               Nasi yang di goreng dengan bumbu khas indonesia seperti bawang kecap manis,
               dan rempah pilihan,disajikan dengan telur, ayam, dan kerupuk.
            </p>
        </div>

        <div class="food-card">
            <img src="{{ asset('assets/soto ayam.jpeg') }}" alt="Menu">
            <h3>SOTO AYAM</h3>
            <p>
               Soto ayam berkuah kuning yang gurih dan segar,Terbuat dari kaludu aya kampung dengan rempah seperti kunyit,
               serai,dan daun jeruk di sajikan dengan suun, telur, dan bawang goreng.
            </p>
        </div>

        <div class="food-card">
            <img src="{{ asset('assets/rendang sapi.jpeg') }}" alt="Menu">
            <h3>RENDANG</h3>
            <p>
              Daging sapi di masak perlahan dengan santan dan rempah rempah pilihan hingga meresap sempurna.
              kelezatan khas minangkabau. yang mendunia.
            </p>
        </div>

        <div class="food-card">
            <img src="{{ asset('assets/gado gado.jpeg') }}" alt="Menu">
            <h3>GADO-GADO</h3>
            <p>
                Salad sayuran segar yang di siram bumbu kacang khas indonesia.
                Kaya serat dan protein, cocok untuk menu sehat sehari-hari.
            </p>
        </div>

    </div>

</section>

<section class="home-news">

<h2>BERITA KAMI</h2>
<div class="news-grid">
    @if($berita->count() > 0)
        <div class="news-main-card">
            <img src="{{ asset('storage/' . $berita[0]->gambar) }}" alt="{{ $berita[0]->judul }}">
            <div class="news-content">
                <h3>{{ $berita[0]->judul }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($berita[0]->isi, 110) }}</p>
                <div class="news-footer">
                    <a href="{{ route('berita.show', $berita[0]->id) }}" class="read-more">Baca selengkapnya</a>
                    <span class="dots">...</span>
                </div>
            </div>
        </div>
    @endif
    <div class="news-sub-grid">
        @foreach($berita->skip(1) as $item)
            <div class="news-sub-card">
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                <div class="news-content">
                    <h3>{{ $item->judul }}</h3>
                   <p>{{ \Illuminate\Support\Str::limit($item->isi, 65) }}</p>
                    <div class="read-more-row">
                        <a href="{{ route('berita.show', $item->id) }}" class="read-more">Baca selengkapnya</a>
                        <span class="titik-tiga">...</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</section>

<section class="home-gallery">

    <h2>GALERI KAMI</h2>

    <div class="gallery-grid">

        <img src="{{ asset('assets/RENDANG.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets/NASI GORENG (2).jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets/GDO-GADO.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets2/pisang rai.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets/KLEPON.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets2/lupis.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets/DAWET AYU 2.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets2/wedang seraba.jpeg') }}" alt="Makanan">
        <img src="{{ asset('assets2/ubi.jpg') }}" alt="Makanan">

    </div>

    <div class="gallery-btn-container">
        <a href="{{ route('galeri') }}" class="btn-black">
            LIHAT LEBIH BANYAK
        </a>
    </div>

</section>

<footer class="footer home-footer">
    <div class="footer-container">
        <div class="footer-about">
            <h2>{{ $websiteSetting?->footer_title ?? 'Tasty Food' }}</h2>
            <p>{{ $websiteSetting?->footer_description ?? 'Menyajikan makanan khas indonesia yang autemtik dengan cita rasa terbaik.' }}</p>
            <div class="footer-social">
                <a href="#"><img src="{{ asset('assets/001-facebook@2x.png') }}" alt="Facebook"></a>
                <a href="#"><img src="{{ asset('assets/002-twitter@2x.png') }}" alt="Twitter"></a>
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
