@extends('layouts.admin')

@section('title', 'Tentang Kami')

@section('content')
<section class="main">
    <div class="container-fluid">
        <h1 class="page-title">Tentang Kami</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="tentang-card">
            <form action="{{ route('admin.tentang.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

              <h3 class="section-title">TASTY FOOD</h3>

<div class="mb-4">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $tentang->judul ?? 'Tasty Food') }}" required>
</div>

<div class="mb-4">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="10" required>{{ old('deskripsi', $tentang->deskripsi ?? '') }}</textarea>
    <small class="text-muted">Untuk membuat 2 paragraf, beri satu baris kosong di antara paragraf pertama dan kedua.</small>
</div>
                <div class="mb-4">
                    <label class="form-label">Foto 1</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    @if($tentang->gambar)
                        <img src="{{ asset('storage/'.$tentang->gambar) }}" class="preview-image" alt="Foto Tentang 1">
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto 2</label>
                    <input type="file" name="gambar_2" class="form-control" accept="image/*">
                    @if($tentang->gambar_2)
                        <img src="{{ asset('storage/'.$tentang->gambar_2) }}" class="preview-image" alt="Foto Tentang 2">
                    @endif
                </div>

                <hr>

                <h3 class="section-title">VISI</h3>

                <div class="mb-4">
                    <label class="form-label">Deskripsi Visi</label>
                    <textarea name="visi" class="form-control" rows="6">{{ old('visi', $tentang->visi ?? '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Visi 1</label>
                    <input type="file" name="visi_gambar" class="form-control" accept="image/*">
                    @if($tentang->visi_gambar)
                        <img src="{{ asset('storage/'.$tentang->visi_gambar) }}" class="preview-image" alt="Foto Visi 1">
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Visi 2</label>
                    <input type="file" name="visi_gambar_2" class="form-control" accept="image/*">
                    @if($tentang->visi_gambar_2)
                        <img src="{{ asset('storage/'.$tentang->visi_gambar_2) }}" class="preview-image" alt="Foto Visi 2">
                    @endif
                </div>

                <hr>

                <h3 class="section-title">MISI</h3>

                <div class="mb-4">
                    <label class="form-label">Deskripsi Misi</label>
                    <textarea name="misi" class="form-control" rows="6">{{ old('misi', $tentang->misi ?? '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Misi</label>
                    <input type="file" name="misi_gambar" class="form-control" accept="image/*">
                    @if($tentang->misi_gambar)
                        <img src="{{ asset('storage/'.$tentang->misi_gambar) }}" class="preview-image" alt="Foto Misi">
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</section>
@endsection