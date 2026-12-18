<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Admin Tasty Food</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <div class="login-left">

            <div class="login-brand">
                <h1>Tasty Food</h1>
                <span>ADMIN PANEL</span>
            </div>

            <div class="login-welcome">
                <h2>Selamat Datang<br>kembali.</h2>

                <p>
                    Kelola konten website Tasty Food dengan mudah
                    melalui halaman administrator.
                </p>
            </div>
        </div>

        <div class="login-right">

            <form action="{{ route('login.process') }}" method="POST" class="login-form">
                @csrf

                <div class="login-icon">
                    <i class="fas fa-user-shield"></i>
                </div>

                <h2>Login</h2>

                <p class="login-subtitle">
                    Silakan masuk untuk mengakses Dashboard Admin Tasty Food.
                </p>

                @if(session('error'))
                    <div class="login-alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="login-group">
                    <label>Username</label>

                    <div class="login-input">
                        <i class="fas fa-user"></i>

                        <input
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            required
                        >
                    </div>
                </div>

                <div class="login-group">
                    <label>Password</label>

                    <div class="login-input">
                        <i class="fas fa-lock"></i>

                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <i class="fas fa-arrow-right-to-bracket"></i>
                    Login
                </button>

                <div class="login-footer">
                    Tasty Food Admin Panel
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>
