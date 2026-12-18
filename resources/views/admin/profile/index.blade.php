```blade
@extends('layouts.admin')
@section('title', 'Profile Saya')
@section('content')
<section class="main">
<section class="profile-page">
    <div class="profile-card">
        <div class="avatar">
            {{ strtoupper(substr($admin->nama, 0, 1)) }}
        </div>
        <h3>{{ $admin->nama }}</h3>
        <p>{{ $admin->email }}</p>
        <span>Admin</span>
        <hr>
        <small>Bergabung sejak {{ $admin->created_at->format('d M Y') }}</small>
    </div>

    <div class="profile-form">
        <h3>Edit Profil</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div>
                    <label for="nama">Nama *</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $admin->nama) }}" required>
                </div>

                <div>
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                </div>
            </div>

            <hr>

            <h4>Ganti Password</h4>
            <p>Kosongkan jika password tidak ingin diubah.</p>

            <div class="form-group">
                <label for="password_saat_ini">Password Saat Ini</label>
                <input type="password" id="password_saat_ini" name="password_saat_ini">
            </div>

            <div class="form-row">
                <div>
                    <label for="password_baru">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru">
                </div>

                <div>
                    <label for="password_baru_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_baru_confirmation" name="password_baru_confirmation">
                </div>
            </div>

            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>
</section>
@endsection