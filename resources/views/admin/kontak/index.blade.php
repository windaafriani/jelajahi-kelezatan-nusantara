@extends('layouts.admin')
@section('title','Data Kontak')
@section('content')
<section class="main">
    <section class="kontak-page">
        <div class="kontak-header">
            <div>
                <span class="kontak-label">ADMIN PANEL</span>
                <h2>Data Kontak</h2>
                <p>Kelola informasi kontak Tasty Food dengan mudah.</p>
            </div>
            <a href="{{ route('admin.kontak.create') }}" class="btn-tambah-kontak">
                <i class="fas fa-plus"></i>
                Tambah Kontak
            </a>
        </div>
        <div class="kontak-grid">
            @forelse($kontak as $item)
                <div class="kontak-card">
                    <div class="kontak-card-header">
                        <div class="kontak-icon">
                            <i class="fas fa-address-card"></i>
                        </div>
                        <div>
                            <h3>Informasi Kontak</h3>
                            <span>Data Kontak Tasty Food</span>
                        </div>
                    </div>
                    <div class="kontak-list">
                        <div class="kontak-item">
                            <div class="kontak-item-icon">
                                <i class="fas fa-location-dot"></i>
                            </div>
                            <div>
                                <small>Alamat</small>
                                <p>{{ $item->alamat }}</p>
                            </div>
                        </div>
                        <div class="kontak-item">
                            <div class="kontak-item-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <small>Telepon</small>
                                <p>{{ $item->telepon }}</p>
                            </div>
                        </div>
                        <div class="kontak-item">
                            <div class="kontak-item-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <small>Email</small>
                                <p>{{ $item->email }}</p>
                            </div>
                        </div>
                        <div class="kontak-item">
                            <div class="kontak-item-icon">
                                <i class="fas fa-map"></i>
                            </div>
                            <div>
                                <small>Google Maps</small>
                                <p>{{ $item->maps ? 'Tersedia' : 'Belum tersedia' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="kontak-actions">
                        <a href="{{ route('admin.kontak.show', $item->id) }}" class="kontak-edit">
                            <i class="fas fa-eye"></i>
                            Detail
                        </a>
                        <a href="{{ route('admin.kontak.edit',$item->id) }}" class="kontak-edit">
                            <i class="fas fa-pen"></i>
                            Edit
                        </a>
                        <form action="{{ route('admin.kontak.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data kontak ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="kontak-hapus">
                                <i class="fas fa-trash"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="kontak-kosong">
                    <i class="fas fa-address-book"></i>
                    <h3>Belum Ada Data Kontak</h3>
                    <p>Silakan tambahkan informasi kontak Tasty Food.</p>
                    <a href="{{ route('admin.kontak.create') }}" class="btn-tambah-kontak">
                        <i class="fas fa-plus"></i>
                        Tambah Kontak
                    </a>
                </div>
            @endforelse
        </div>
    </section>
</section>
@endsection
