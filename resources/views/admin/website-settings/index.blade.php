@extends('layouts.admin')

@section('title', 'Setting Website')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <p class="text-muted mb-4">Atur informasi yang tampil pada judul tab browser, navbar, dan footer website.</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.website-settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <h5 class="mb-3">Tulisan Banner Beranda</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label" for="hero_title_top">Baris pertama</label>
                        <input class="form-control" id="hero_title_top" name="hero_title_top" value="{{ old('hero_title_top', $setting->hero_title_top ?? 'NIKMATI') }}" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="hero_title_bottom">Baris kedua</label>
                        <input class="form-control" id="hero_title_bottom" name="hero_title_bottom" value="{{ old('hero_title_bottom', $setting->hero_title_bottom ?? 'KELEZATAN NUSANTARA') }}" maxlength="150" required>
                    </div>
                </div>

                <h5 class="mb-3">Judul Website</h5>
                <div class="mb-4">
                    <label class="form-label" for="site_title">Judul pada tab browser</label>
                    <input class="form-control" id="site_title" name="site_title" value="{{ old('site_title', $setting->site_title) }}" required>
                </div>

                <h5 class="mb-3">Navbar</h5>
                <div class="mb-3">
                    <label class="form-label" for="navbar_brand">Nama / logo teks</label>
                    <input class="form-control" id="navbar_brand" name="navbar_brand" value="{{ old('navbar_brand', $setting->navbar_brand) }}" required>
                </div>
                <div class="row g-3 mb-4">
                    @foreach(['home' => 'Home', 'tentang' => 'Tentang', 'berita' => 'Berita', 'galeri' => 'Galeri', 'kontak' => 'Kontak'] as $field => $label)
                        <div class="col-md-4">
                            <label class="form-label" for="nav_{{ $field }}">Menu {{ $label }}</label>
                            <input class="form-control" id="nav_{{ $field }}" name="nav_{{ $field }}" value="{{ old('nav_'.$field, $setting->{'nav_'.$field}) }}" required>
                        </div>
                    @endforeach
                </div>

                <h5 class="mb-3">Footer</h5>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="footer_title">Judul footer</label><input class="form-control" id="footer_title" name="footer_title" value="{{ old('footer_title', $setting->footer_title) }}" required></div>
                    <div class="col-md-6"><label class="form-label" for="footer_email">Email</label><input class="form-control" type="email" id="footer_email" name="footer_email" value="{{ old('footer_email', $setting->footer_email) }}"></div>
                    <div class="col-12"><label class="form-label" for="footer_description">Deskripsi</label><textarea class="form-control" id="footer_description" name="footer_description" rows="3">{{ old('footer_description', $setting->footer_description) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label" for="footer_phone">Telepon</label><input class="form-control" id="footer_phone" name="footer_phone" value="{{ old('footer_phone', $setting->footer_phone) }}"></div>
                    <div class="col-md-6"><label class="form-label" for="footer_address">Alamat</label><input class="form-control" id="footer_address" name="footer_address" value="{{ old('footer_address', $setting->footer_address) }}"></div>
                    <div class="col-12"><label class="form-label" for="footer_copyright">Copyright</label><input class="form-control" id="footer_copyright" name="footer_copyright" value="{{ old('footer_copyright', $setting->footer_copyright) }}"></div>
                </div>

                <button class="btn btn-primary mt-4" type="submit"><i class="fas fa-save me-1"></i> Simpan Pengaturan</button>
            </form>
        </div>
    </div>
@endsection
