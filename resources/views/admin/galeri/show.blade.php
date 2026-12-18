@extends('layouts.admin')

@section('title', 'Detail Galeri')

@section('content')

<section class="main">
    <section class="galeri-detail-page">
        <div class="galeri-detail-header">
            <div>
                <span>GALERI</span>
                <h2>{{ $galeri->judul }}</h2>
            </div>
            <a href="{{ route('admin.galeri.index') }}" class="galeri-detail-kembali">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    <div class="galeri-detail-card">
        <div class="galeri-detail-image">
            <img src="{{ asset('storage/'.$galeri->gambar) }}" alt="{{ $galeri->judul }}">
        </div>

        <div class="galeri-detail-content">
            <span class="galeri-detail-label">INFORMASI GALERI</span>
            <h1>{{ $galeri->judul }}</h1>
            <p>{{ $galeri->deskripsi }}</p>

            <div class="galeri-detail-actions">
                <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="galeri-detail-edit">
                    <i class="fas fa-pen"></i>
                    Edit
                </a>

                <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="galeri-detail-hapus">
                        <i class="fas fa-trash"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
</section>
@endsection
