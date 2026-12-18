@extends('layouts.admin')

@section('title', 'Detail Berita')

@section('content')
<section class="main">
    <section class="berita-detail-page">
        <div class="berita-detail-header">
            <div>
                <span>BERITA</span>
                <h2>{{ $berita->judul }}</h2>
            </div>

            <a href="{{ route('admin.berita.index') }}" class="berita-detail-kembali">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <div class="berita-detail-card">
            <div class="berita-detail-image">
                @if($berita->gambar)
                    <img src="{{ asset('storage/'.$berita->gambar) }}" alt="{{ $berita->judul }}">
                @else
                    <div class="berita-no-image">
                        <i class="fas fa-image"></i>
                        <span>Tidak ada gambar</span>
                    </div>
                @endif
            </div>

            <div class="berita-detail-content">
                <span class="berita-detail-label">INFORMASI BERITA</span>

                <h1>{{ $berita->judul }}</h1>

                <div class="berita-detail-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ $berita->created_at->format('d F Y') }}
                </div>

                <p>{!! nl2br(e($berita->isi)) !!}</p>

                <div class="berita-detail-actions">
                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="berita-detail-edit">
                        <i class="fas fa-pen"></i>
                        Edit
                    </a>

                    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="berita-detail-hapus">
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