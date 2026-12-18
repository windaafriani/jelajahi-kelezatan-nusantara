<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kuliner nusantara lengkap di bandung</title>
    <meta name="description" content="kuliner nusantara terlengkap di bandung">
    <meta name="keywords" content="jelajahi kelezatan nusantara">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ time() }}">

    @if(request()->routeIs('home', 'home.page'))
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @elseif(request()->is('tentang'))
        <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    @elseif(request()->is('berita'))
        <link rel="stylesheet" href="{{ asset('css/berita.css') }}">
    @elseif(request()->is('berita/*'))
        <link rel="stylesheet" href="{{ asset('css/berita-detail.css') }}">
    @elseif(request()->is('galeri'))
        <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
    @elseif(request()->is('kontak'))
        <link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/public-header.css') }}?v={{ filemtime(public_path('css/public-header.css')) }}">


</head>

<body>

@yield('content')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.querySelector("nav.tentang-navbar");

    if (!navbar) return;

    function updateNavbar() {
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }

    window.addEventListener("scroll", updateNavbar);
    updateNavbar();
});
</script>