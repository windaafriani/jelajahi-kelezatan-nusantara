@extends('layouts.app')

@section('content')

<section class="page-hero tentang-hero">

    <nav class="navbar dark-navbar tentang-navbar">
        <a href="{{ route('home') }}" class="logo">
            {{ $websiteSetting?->navbar_brand ?? 'TASTY FOOD' }}
        </a>

        <div class="nav-menu">
            <a href="{{ route('home') }}">{{ $websiteSetting?->nav_home ?? 'HOME' }}</a>
            <a href="{{ route('tentang') }}" class="active">{{ $websiteSetting?->nav_tentang ?? 'TENTANG' }}</a>
            <a href="{{ route('berita') }}">{{ $websiteSetting?->nav_berita ?? 'BERITA' }}</a>
            <a href="{{ route('galeri') }}">{{ $websiteSetting?->nav_galeri ?? 'GALERI' }}</a>
            <a href="{{ route('kontak') }}">{{ $websiteSetting?->nav_kontak ?? 'KONTAK' }}</a>
        </div>
    </nav>

    <h1>TENTANG KAMI</h1>

</section>

    <section class="content-section tasty-section">
        <div class="container">

            <div class="grid-2">

            <div class="text-box">
    <h2>{{ $tentang->judul ?? 'TENTANG KAMI' }}</h2>

    @php
        $deskripsi = $tentang->deskripsi ?? "Kami berusaha menyajikan informasi dengan bahasa yang sederhana 
dan mudah dipahami. Selain memberikan informasi, website ini juga menampilkan berbagai 
gambar makanan yang menarik sehingga pengunjung dapat memperoleh gambaran mengenai hidangan 
yang ditampilkan. Dengan tampilan yang sederhana dan nyaman, pengunjung diharapkan dapat menemukan 
informasi yang dibutuhkan dengan lebih mudah.

Tasty Food hadir untuk mengajak pengunjung mengenal lebih dekat kekayaan 
kuliner Nusantara. Setiap makanan memiliki cerita, cita rasa, dan keunikan 
tersendiri yang menjadi bagian dari budaya Indonesia. Melalui website ini, 
kami ingin menyajikan berbagai informasi kuliner dengan cara yang menarik 
sehingga pengunjung dapat menemukan makanan khas dari berbagai daerah 
sekaligus menikmati keberagaman rasa yang dimiliki Indonesia.";

        $paragraf = preg_split("/\r\n\s*\r\n|\n\s*\n/", trim($deskripsi));
    @endphp

    <p>
        <strong>{{ $paragraf[0] ?? '' }}</strong>
    </p>

    @if(isset($paragraf[1]))
        <p>{{ $paragraf[1] }}</p>
    @endif
</div>
                <div class="image-grid">
                    @if($tentang && $tentang->gambar)
                <img src="{{ asset('storage/' . $tentang->gambar) }}" alt="Makanan">
                @else
                 <img src="{{ asset('assets2/background.jpeg') }}" alt="Makanan">
                 @endif
                    @if($tentang && $tentang->gambar_2)
               <img src="{{ asset('storage/' . $tentang->gambar_2) }}" alt="Masakan">
                @else
               <img src="{{ asset('assets2/mejaaa.png') }}" alt="Masakan">
                @endif
                </div>
            </div>
        </div>
    </section>

    <section class="content-section bg-gray">
        <div class="container">
            <div class="grid-2">
                <div class="image-grid">
            @if($tentang && $tentang->visi_gambar)
            <img src="{{ asset('storage/' . $tentang->visi_gambar) }}" alt="Visi">
            @else
           <img src="{{ asset('assets/RENDANG.jpeg') }}" alt="Masakan">
            @endif

            @if($tentang && $tentang->visi_gambar_2)
           <img src="{{ asset('storage/' . $tentang->visi_gambar_2) }}" alt="Visi">
            @else
        <img src="{{ asset('assets2/nasi rendang .jpeg') }}" alt="Masakan">
       @endif
     </div>
                <div class="text-box">
                    <h3>VISI</h3>

                    <p>
                {{ $tentang->visi ?? 'Menjadi media informasi kuliner yang informatif,
                 menarik, dan mudah diakses oleh berbagai kalangan. Kami ingin menghadirkan 
                 informasi yang dapat menambah pengetahuan serta memberikan pengalaman yang menyenangkan
                  bagi pengunjung dalam mengenal berbagai macam makanan dan perkembangan dunia kuliner.' }}
               </p>
                </div>
            </div>
        </div>
    </section>
    <section class="content-section misi-section">
        <div class="container">

            <div class="grid-2">
    <div class="text-box">
        <h3>MISI</h3>
    <p>

    {{ $tentang->misi ?? 'Menyediakan informasi mengenai makanan dan kuliner secara jelas, menarik, dan mudah dipahami. 
     Menampilkan berbagai jenis makanan dengan gambar yang menarik serta memberikan informasi yang bermanfaat bagi pengunjung.
    Selain itu, kami terus berusaha mengembangkan tampilan dan isi website agar lebih nyaman digunakan serta dapat menjadi sumber
     informasi yang berguna bagi masyarakat.' }}
   </p>
     
</div>

 <div class="image-grid misi-image">
    @if($tentang && $tentang->misi_gambar)
        <img src="{{ asset('storage/' . $tentang->misi_gambar) }}" alt="Misi">
    @else
        <img src="{{ asset('assets/RENDANG.jpeg') }}" alt="Masakan">
    @endif
</div>
            </div>
        </div>
    </section>

   <footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <h2>{{ $websiteSetting?->footer_title ?? 'Tasty Food' }}</h2>
            <p>
                {{ $websiteSetting?->footer_description ?? 'Menyajikan makanan khas indonesia yang autentik dengan cita rasa terbaik.' }}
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