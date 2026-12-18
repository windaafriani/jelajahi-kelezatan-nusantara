@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
<section class="main">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Edit Berita</h3>
                <p class="text-muted mb-0">Perbarui informasi berita</p>
            </div>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.berita.update', ['berita' => $berita->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul Berita</label>
                        <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label fw-semibold">Isi Berita</label>
                        <textarea id="isi" name="isi" class="form-control" rows="8" required>{{ old('isi', $berita->isi) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="gambar" class="form-label fw-semibold">Gambar Berita</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    @if($berita->gambar)
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">Gambar Saat Ini</label>
                            <img src="{{ asset('storage/'.$berita->gambar) }}" alt="{{ $berita->judul }}" style="width:180px;height:120px;object-fit:cover;border-radius:8px;">
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.berita.index') }}" class="btn btn-light border">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection