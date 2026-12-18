
@extends('layouts.app')

@section('title', $berita->judul)

@section('content')

<nav class="detail-site-nav" aria-label="Navigasi utama">
    <a class="detail-site-brand" href="{{ route('home') }}">TASTY FOOD</a>
    <div class="detail-site-links">
        <a href="{{ route('home') }}">{{ $websiteSetting?->nav_home ?? 'HOME' }}</a>
        <a href="{{ route('tentang') }}">{{ $websiteSetting?->nav_tentang ?? 'TENTANG' }}</a>
        <a href="{{ route('berita') }}">{{ $websiteSetting?->nav_berita ?? 'BERITA' }}</a>
        <a href="{{ route('galeri') }}">{{ $websiteSetting?->nav_galeri ?? 'GALERI' }}</a>
        <a href="{{ route('kontak') }}">{{ $websiteSetting?->nav_kontak ?? 'KONTAK' }}</a>
    </div>
</nav>

<section class="detail-berita">

    <div class="detail-container">

        <div class="detail-header">
            <span class="detail-label">BERITA</span>

            <h1>{{ $berita->judul }}</h1>
        </div>

        <div class="detail-image-wrapper">
            <img
                src="{{ asset('storage/' . $berita->gambar) }}"
                alt="{{ $berita->judul }}"
                class="detail-image"
            >
        </div>

        <div class="detail-info">

            <div class="detail-date">
                {{ $berita->created_at ? $berita->created_at->format('d F Y') : '' }}
            </div>

            <div class="detail-text">

                @php
                    $judul = strtolower(trim($berita->judul));
                @endphp

                @if(str_contains($judul, 'nasi liwet'))

                    <p>
                        Nasi liwet merupakan salah satu makanan tradisional Indonesia
                        yang memiliki cita rasa gurih dan aroma yang khas. Hidangan
                        ini dikenal sebagai makanan yang sederhana namun memiliki
                        rasa yang lezat dan cocok dinikmati bersama keluarga.
                    </p>

                    <p>
                        Nasi liwet biasanya dimasak menggunakan beras dengan tambahan
                        santan, daun salam, serai, bawang, dan berbagai bumbu lainnya.
                        Proses memasaknya membuat bumbu meresap ke dalam nasi sehingga
                        menghasilkan aroma yang harum dan rasa yang gurih.
                    </p>

                    <p>
                        Nasi liwet biasanya disajikan bersama berbagai lauk seperti
                        ayam, ikan asin, tahu, tempe, telur, sambal, dan lalapan.
                        Penyajiannya secara bersama-sama juga membuat nasi liwet
                        sering menjadi pilihan dalam acara keluarga dan kegiatan
                        berkumpul.
                    </p>

                    <p>
                        Nasi liwet menjadi salah satu bagian dari kekayaan kuliner
                        Nusantara yang masih banyak digemari hingga saat ini.
                    </p>

                @elseif(str_contains($judul, 'bakso'))

                    <p>
                        Bakso merupakan salah satu makanan yang sangat populer di
                        Indonesia. Makanan ini dikenal dengan bentuknya yang bulat,
                        teksturnya yang kenyal, dan kuahnya yang gurih sehingga
                        cocok dinikmati kapan saja.
                    </p>

                    <p>
                        Bakso umumnya dibuat dari daging yang digiling kemudian
                        dicampur dengan tepung tapioka dan berbagai bumbu. Adonan
                        tersebut dibentuk menjadi bulatan dengan ukuran yang
                        beragam lalu dimasak hingga matang.
                    </p>

                    <p>
                        Dalam penyajiannya, bakso biasanya dilengkapi dengan kuah
                        kaldu hangat, mie, bihun, tahu, sayuran, daun bawang, dan
                        bawang goreng. Sambal, saus, serta kecap dapat ditambahkan
                        sesuai selera.
                    </p>

                    <p>
                        Berbagai jenis bakso dapat ditemukan di Indonesia, mulai
                        dari bakso urat, bakso telur, bakso kecil, hingga bakso
                        dengan berbagai macam isian.
                    </p>

                @elseif(str_contains($judul, 'rendang'))

                    <p>
                        Rendang merupakan salah satu makanan khas Indonesia yang
                        terkenal dengan cita rasanya yang kaya dan bumbu yang kuat.
                        Hidangan ini berasal dari Sumatera Barat dan telah menjadi
                        salah satu kuliner Nusantara yang sangat dikenal.
                    </p>

                    <p>
                        Rendang dibuat menggunakan daging yang dimasak bersama
                        santan dan berbagai rempah seperti cabai, bawang, serai,
                        lengkuas, jahe, dan rempah lainnya. Proses memasaknya
                        dilakukan secara perlahan agar bumbu dapat meresap ke dalam
                        daging.
                    </p>

                    <p>
                        Proses memasak yang cukup lama membuat daging rendang
                        memiliki tekstur yang lembut serta warna yang lebih gelap
                        dengan aroma rempah yang kuat.
                    </p>

                    <p>
                        Rendang biasanya disajikan bersama nasi putih dan berbagai
                        pelengkap. Keunikan bumbu dan proses pembuatannya membuat
                        rendang menjadi salah satu makanan Indonesia yang banyak
                        dikenal hingga ke berbagai negara.
                    </p>

                @elseif(str_contains($judul, 'soto'))

                    <p>
                        Soto merupakan makanan berkuah khas Indonesia yang memiliki
                        banyak variasi di berbagai daerah. Setiap daerah mempunyai
                        ciri khas tersendiri dari segi kuah, bumbu, bahan pelengkap,
                        dan cara penyajiannya.
                    </p>

                    <p>
                        Soto dapat dibuat menggunakan berbagai bahan utama seperti
                        ayam, daging sapi, atau jeroan. Kuahnya dapat berupa kuah
                        bening maupun kuah yang lebih kental dengan tambahan rempah
                        dan bumbu khas.
                    </p>

                    <p>
                        Soto biasanya disajikan bersama nasi atau lontong serta
                        dilengkapi dengan tauge, daun bawang, seledri, bawang goreng,
                        telur, dan berbagai pelengkap lainnya.
                    </p>

                    <p>
                        Keberagaman jenis soto menunjukkan kekayaan kuliner Indonesia
                        yang memiliki banyak cita rasa dan tradisi makanan di setiap
                        daerah.
                    </p>

                @elseif(str_contains($judul, 'sate'))

                    <p>
                        Sate merupakan salah satu makanan khas Indonesia yang sangat
                        populer. Makanan ini dibuat dari potongan daging yang
                        ditusuk menggunakan tusukan kemudian dibakar hingga matang.
                    </p>

                    <p>
                        Daging yang digunakan untuk membuat sate dapat berupa ayam,
                        kambing, sapi, maupun jenis daging lainnya. Sebelum dibakar,
                        daging biasanya diberi bumbu agar menghasilkan rasa yang
                        gurih dan aroma yang khas.
                    </p>

                    <p>
                        Sate biasanya disajikan bersama saus kacang, kecap, bawang
                        merah, cabai, lontong, atau nasi. Setiap daerah memiliki
                        variasi sate dengan bumbu dan cara penyajian yang berbeda.
                    </p>

                    <p>
                        Rasa yang khas serta cara memasaknya yang sederhana membuat
                        sate menjadi salah satu kuliner Indonesia yang banyak
                        digemari masyarakat.
                    </p>

                @elseif(str_contains($judul, 'wedang seraba'))

                    <p>
                        Wedang seraba merupakan minuman tradisional yang memiliki
                        cita rasa hangat dan cocok dinikmati ketika cuaca dingin.
                        Minuman ini menjadi salah satu pilihan minuman tradisional
                        yang memiliki rasa khas dari perpaduan rempah dan bahan
                        lainnya.
                    </p>

                    <p>
                        Minuman tradisional seperti wedang biasanya dibuat dengan
                        bahan-bahan yang memberikan rasa dan aroma yang khas.
                        Penyajiannya dalam keadaan hangat membuat minuman ini terasa
                        nyaman untuk dinikmati bersama keluarga.
                    </p>

                    <p>
                        Keberadaan berbagai macam minuman tradisional menunjukkan
                        bahwa Indonesia memiliki kekayaan kuliner yang tidak hanya
                        berasal dari makanan, tetapi juga dari berbagai jenis
                        minuman khas daerah.
                    </p>

                @elseif(str_contains($judul, 'es ubi ungu'))

                    <p>
                        Es ubi ungu merupakan minuman atau hidangan pencuci mulut
                        yang memiliki warna ungu menarik dan rasa manis yang segar.
                        Ubi ungu menjadi bahan utama yang memberikan warna alami
                        sekaligus cita rasa khas.
                    </p>

                    <p>
                        Ubi ungu dapat diolah menjadi berbagai bentuk sajian dan
                        dipadukan dengan bahan lainnya seperti susu, santan, gula,
                        es, atau bahan pelengkap sesuai dengan resep yang digunakan.
                    </p>

                    <p>
                        Perpaduan rasa manis dan sensasi dingin membuat es ubi ungu
                        cocok dinikmati sebagai hidangan penutup maupun camilan.
                    </p>

                @elseif(str_contains($judul, 'es pisang ijo'))

                    <p>
                        Es pisang ijo merupakan salah satu makanan penutup khas
                        Indonesia yang dikenal dengan tampilannya yang menarik dan
                        rasanya yang manis serta menyegarkan.
                    </p>

                    <p>
                        Hidangan ini menggunakan pisang yang dibalut dengan adonan
                        berwarna hijau. Pisang tersebut kemudian disajikan bersama
                        bubur atau saus yang lembut, sirup, dan es sehingga
                        menghasilkan perpaduan rasa yang manis dan segar.
                    </p>

                    <p>
                        Es pisang ijo sering disajikan sebagai hidangan penutup,
                        terutama ketika cuaca sedang panas. Warna hijau dari
                        pembungkus pisang menjadi salah satu ciri khas makanan ini.
                    </p>

                    <p>
                        Es pisang ijo menjadi salah satu contoh kuliner tradisional
                        yang memiliki tampilan unik sekaligus cita rasa yang khas.
                    </p>

                @elseif(str_contains($judul, 'dawet ayu'))

                    <p>
                        Dawet Ayu merupakan minuman tradisional yang terkenal dengan
                        rasa manis dan segarnya. Minuman ini menjadi salah satu
                        kuliner khas yang banyak digemari karena cocok diminum saat
                        cuaca panas.
                    </p>

                    <p>
                        Dawet Ayu biasanya terdiri dari cendol berwarna hijau,
                        santan, gula merah cair, dan es. Perpaduan bahan tersebut
                        menghasilkan rasa manis, gurih, dan menyegarkan.
                    </p>

                    <p>
                        Cendol pada Dawet Ayu memiliki tekstur yang lembut dan
                        kenyal. Minuman ini sering disajikan dalam berbagai acara
                        maupun sebagai minuman sehari-hari.
                    </p>

                    <p>
                        Dawet Ayu menjadi salah satu contoh minuman tradisional
                        Indonesia yang tetap dikenal dan digemari hingga sekarang.
                    </p>

                @elseif(str_contains($judul, 'lupis'))

                    <p>
                        Lupis merupakan salah satu jajanan tradisional Indonesia
                        yang dibuat dari beras ketan. Jajanan ini memiliki tekstur
                        yang lembut dan kenyal dengan rasa manis dari gula merah.
                    </p>

                    <p>
                        Lupis biasanya dibuat dari beras ketan yang dimasak hingga
                        matang kemudian dibentuk dan disajikan dengan parutan
                        kelapa serta gula merah cair.
                    </p>

                    <p>
                        Perpaduan ketan yang gurih, kelapa parut, dan gula merah
                        menghasilkan rasa yang sederhana tetapi khas. Lupis sering
                        ditemukan sebagai jajanan pasar dan dapat dinikmati sebagai
                        sarapan maupun camilan.
                    </p>

                    <p>
                        Lupis menjadi salah satu jajanan tradisional yang masih
                        banyak digemari karena bahan-bahannya sederhana dan cita
                        rasanya khas.
                    </p>

                @elseif(str_contains($judul, 'putu ayu'))

                    <p>
                        Putu Ayu merupakan salah satu jajanan pasar tradisional
                        Indonesia yang memiliki bentuk menarik dan rasa yang lembut.
                        Kue ini dikenal dengan warna hijau serta taburan kelapa
                        parut di bagian atasnya.
                    </p>

                    <p>
                        Putu Ayu biasanya dibuat menggunakan tepung terigu atau
                        tepung beras, gula, santan, telur, dan bahan pemberi aroma
                        seperti pandan. Adonan kemudian dikukus hingga matang.
                    </p>

                    <p>
                        Kelapa parut memberikan rasa gurih yang berpadu dengan
                        rasa manis dari kue. Teksturnya yang lembut membuat Putu
                        Ayu cocok dinikmati sebagai camilan atau hidangan dalam
                        berbagai acara.
                    </p>

                    <p>
                        Dengan warna dan bentuknya yang khas, Putu Ayu menjadi salah
                        satu jajanan pasar yang masih mudah ditemukan hingga saat
                        ini.
                    </p>

                @elseif(str_contains($judul, 'dadar gulung'))

                    <p>
                        Dadar gulung merupakan salah satu jajanan tradisional
                        Indonesia yang memiliki bentuk seperti gulungan dengan
                        warna hijau yang khas. Jajanan ini terkenal dengan rasa
                        manis dan teksturnya yang lembut.
                    </p>

                    <p>
                        Kulit dadar gulung dibuat dari adonan tepung yang diberi
                        aroma pandan, kemudian dimasak tipis seperti dadar. Bagian
                        dalamnya biasanya diisi dengan campuran kelapa parut dan
                        gula merah.
                    </p>

                    <p>
                        Perpaduan kulit yang lembut dengan isian kelapa yang manis
                        membuat dadar gulung memiliki cita rasa yang khas. Jajanan
                        ini sering ditemukan di pasar tradisional maupun berbagai
                        acara.
                    </p>

                    <p>
                        Dadar gulung merupakan salah satu contoh jajanan tradisional
                        yang tetap populer dan menjadi bagian dari kekayaan kuliner
                        Indonesia.
                    </p>

                @elseif(str_contains($judul, 'klepon'))

                    <p>
                        Klepon merupakan salah satu jajanan pasar tradisional
                        Indonesia yang berbentuk bulat kecil dengan warna hijau
                        khas. Jajanan ini memiliki tekstur kenyal dan rasa manis
                        yang berasal dari gula merah di dalamnya.
                    </p>

                    <p>
                        Klepon biasanya dibuat menggunakan tepung ketan yang
                        dicampur dengan air dan pewarna atau aroma pandan. Adonan
                        kemudian dibentuk menjadi bulatan dan diberi isian gula
                        merah sebelum direbus hingga matang.
                    </p>

                    <p>
                        Setelah matang, klepon biasanya digulingkan di atas kelapa
                        parut sehingga seluruh permukaannya tertutup kelapa.
                        Perpaduan rasa manis gula merah dan gurihnya kelapa
                        menghasilkan cita rasa yang khas.
                    </p>

                    <p>
                        Klepon menjadi salah satu jajanan tradisional yang banyak
                        digemari dan sering disajikan sebagai camilan maupun
                        hidangan dalam berbagai acara.
                    </p>

                @else

                    <p>
                        {{ $berita->judul }} merupakan salah satu bagian dari
                        kekayaan kuliner Indonesia yang memiliki cita rasa dan
                        karakteristik tersendiri.
                    </p>

                    <p>
                        Setiap makanan memiliki bahan, proses pengolahan, dan cara
                        penyajian yang berbeda sehingga menjadi bagian dari
                        keberagaman kuliner Indonesia.
                    </p>
                @endif
            </div>
        </div>
        <div class="detail-footer">
            <a href="{{ url('/berita') }}" class="btn-kembali">
                ← KEMBALI KE BERITA
            </a>
        </div>
    </div>
</section>
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('css/berita-detail.css') }}">
@endpush
