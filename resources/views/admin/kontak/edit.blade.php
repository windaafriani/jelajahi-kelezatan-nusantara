@extends('layouts.admin')

@section('title','Edit Kontak')

@section('content')

<section class="main">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Edit Kontak</h3>
            <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

    @if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.kontak.update',$kontak->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="4" required>{{ old('alamat',$kontak->alamat) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon',$kontak->telepon) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email',$kontak->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Google Maps</label>
                    <textarea name="maps" class="form-control" rows="5" placeholder="Tempel link Google Maps di sini">{{ old('maps',$kontak->maps) }}</textarea>
                    <small class="text-muted">Masukkan link Google Maps saja, jangan masukkan kode &lt;iframe&gt;.</small>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</section>
@endsection

