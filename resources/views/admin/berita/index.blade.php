@extends('layouts.admin')

@section('title', 'Data Berita')

@section('content')
<section class="main">
    <div class="berita-page">
        <div class="berita-header">
            <div>
                <h2>Data Berita</h2>
                <p>Kelola berita terbaru seputar makanan Nusantara.</p>
            </div>
            <a href="{{ route('admin.berita.create') }}" class="btn-tambah">
                <i class="fas fa-plus"></i> Tambah Berita
            </a>
        </div>

        <div class="berita-grid">
            @forelse($berita as $item)
                <div class="berita-card">
                    <div class="berita-image">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                        <span class="berita-label">BERITA</span>
                    </div>

                    <div class="berita-content">
                        <h3>{{ $item->judul }}</h3>

                        <div class="berita-tanggal">
                            <i class="far fa-calendar-alt"></i>
                            {{ $item->created_at->format('d M Y') }}
                        </div>

                        <div class="berita-actions">
                            <a href="{{ route('admin.berita.show', $item->id) }}" class="btn-lihat" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="berita-kosong">
                    <i class="fas fa-newspaper"></i>
                    <p>Belum ada data berita.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection