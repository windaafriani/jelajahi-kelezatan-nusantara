@extends('layouts.admin')

@section('title','Edit Galeri')

@section('content')
<section class="main">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Edit Galeri</h3>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('admin.galeri.update',$galeri->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input
                            type="text"
                            name="judul"
                            class="form-control"
                            value="{{ old('judul',$galeri->judul) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea
                            name="deskripsi"
                            rows="4"
                            class="form-control"
                            required
                        >{{ old('deskripsi',$galeri->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini</label>

                        @if($galeri->gambar)
                            <div class="mb-3">
                                <img
                                    src="{{ asset('storage/'.$galeri->gambar) }}"
                                    alt="{{ $galeri->judul }}"
                                    style="width:180px;height:120px;object-fit:cover;border-radius:10px;"
                                >
                            </div>
                        @else
                            <p class="text-muted">Belum ada gambar.</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Ganti Gambar</label>
                        <input
                            type="file"
                            name="gambar"
                            class="form-control"
                            accept=".jpg,.jpeg,.png"
                        >
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>

    </div>
</section>
@endsection