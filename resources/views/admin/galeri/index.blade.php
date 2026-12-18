@extends('layouts.admin')
@section('title','Data Galeri')
@section('content')
<section class="main">
    <section class="galeri-page">
        <div class="galeri-header">
            <div>
                <h2>Data Galeri</h2>
                <p>Kelola foto makanan Nusantara.</p>
            </div>
            <a href="{{ route('admin.galeri.create') }}" class="btn-tambah-galeri">
                <i class="fas fa-plus"></i> Tambah Galeri
            </a>
        </div>
        <div class="galeri-grid">
            @forelse($galeri as $item)
                <div class="galeri-card">
                    <div class="galeri-image">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                        <span class="galeri-label">GALERI</span>
                    </div>
                    <div class="galeri-content">
                        <h3>{{ $item->judul }}</h3>
                        <div class="galeri-actions">
                            <a href="{{ route('admin.galeri.show',$item->id) }}" class="galeri-lihat" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.galeri.edit',$item->id) }}" class="galeri-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.galeri.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="galeri-hapus" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="galeri-kosong">
                    <i class="fas fa-images"></i>
                    <p>Belum ada data galeri.</p>
                </div>
            @endforelse
        </div>
    </section>
</section>
@endsection