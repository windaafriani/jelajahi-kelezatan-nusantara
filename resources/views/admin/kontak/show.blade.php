
@extends('layouts.admin')

@section('title', 'Detail Kontak')

@section('content')
<section class="main">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Detail Kontak</h3>

            <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="mb-4">
                    <label class="fw-semibold">Alamat</label>
                    <p class="mb-0 mt-1">{{ $kontak->alamat }}</p>
                </div>

                <div class="mb-4">
                    <label class="fw-semibold">Telepon</label>
                    <p class="mb-0 mt-1">{{ $kontak->telepon }}</p>
                </div>

                <div class="mb-4">
                    <label class="fw-semibold">Email</label>
                    <p class="mb-0 mt-1">{{ $kontak->email }}</p>
                </div>

                <div>
                    <label class="fw-semibold">Google Maps</label>

                    @if ($kontak->maps)
                        <div class="mt-2">
                            {!! $kontak->maps !!}
                        </div>
                    @else
                        <p class="text-muted mt-1">Belum ada Google Maps.</p>
                    @endif
                </div>

                <div class="mt-4">
                    <a href="{{ route('admin.kontak.edit', $kontak->id) }}"
                       class="btn btn-warning">
                        Edit
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection