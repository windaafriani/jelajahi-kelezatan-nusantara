@extends('layouts.admin')
@section('title','Dashboard')

@section('content')

<section class="main">
<div class="dashboard">
    <div class="dashboard-header">
        <div>
            <h1>Dashboard</h1>
            <h4>Selamat datang kembali, Admin 👋</h4>
            <p>Kelola website Tasty Food dengan mudah dari sini.</p>
        </div>
        <div class="dashboard-date">
            <i class="fas fa-calendar"></i>
            09 September 2026
        </div>
    </div>
<div class="dashboard-cards">
    <div class="dashboard-card">
        <div class="card-icon blue">
            <i class="fas fa-circle-info"></i>
        </div>
        <div class="card-content">
        <p>Tentang</p>
        <h2>{{ $totalTentang ?? 0 }}</h2>
        <small>
            <a href="{{ route('admin.tentang.index') }}">Data tersedia →</a>
        </small>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon green">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="card-content">
        <p>Berita</p>
        <h2>{{ $totalBerita ?? 0 }}</h2>
        <small>
            <a href="{{ route('admin.berita.index') }}">Data tersedia →</a>
        </small>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon orange">
            <i class="fas fa-image"></i>
        </div>
        <div class="card-content">
        <p>Galeri</p>
        <h2>{{ $totalGaleri ?? 0 }}</h2>
        <small>
            <a href="{{ route('admin.galeri.index') }}">Data tersedia →</a>
        </small>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon cyan">
            <i class="fas fa-address-book"></i>
        </div>
        <div class="card-content">
        <p>Kontak</p>
        <h2>{{ $totalKontak ?? 0 }}</h2>
        <small>
            <a href="{{ route('admin.kontak.index') }}">Data tersedia →</a>
        </small>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon purple">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="card-content">
        <p>Pesan Masuk</p>
        <h2>{{ $totalPesan ?? 0 }}</h2>
        <small>
            <a href="{{ route('admin.pesan.index') }}">Lihat pesan →</a>
        </small>
        </div>
    </div>
</div>

<div class="dashboard-bottom">
    <div class="dashboard-box">
        <div class="box-title">
            <h4>Berita Terbaru</h4>
            <a href="{{ route('admin.berita.index') }}">Lihat Semua →</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beritaTerbaru as $key => $berita)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $berita->judul }}</td>
                    <td>{{ $berita->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">Belum ada data berita.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="dashboard-box quick-action">
        <h4>Aksi Cepat</h4>

        <a href="{{ route('admin.berita.create') }}">
            <i class="fas fa-plus"></i>
            <span>
                <b>Tambah Berita</b>
                <small>Tambah berita terbaru</small>
            </span>
        </a>

        <a href="{{ route('admin.galeri.create') }}">
            <i class="fas fa-image"></i>
            <span>
                <b>Tambah Galeri</b>
                <small>Tambahkan foto galeri</small>
            </span>
        </a>

        <a href="{{ route('admin.pesan.index') }}">
            <i class="fas fa-envelope"></i>
            <span>
                <b>Lihat Pesan</b>
                <small>Kelola pesan masuk</small>
            </span>
        </a>
    </div>
</div>
</div>
</section>
@endsection
