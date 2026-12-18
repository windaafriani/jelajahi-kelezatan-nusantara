
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Tasty Food</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f2f2f2;
        }

        .forgot-card {
            width: 400px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #222;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.85;
        }

        .back-login {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #ffe5e5;
            color: #c62828;
        }
    </style>
</head>
<body>

<div class="forgot-card">
    <h1>Lupa Password</h1>

    <p class="description">
        Masukkan email admin dan password baru.
    </p>

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('forgot.password.reset') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email Admin</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password_baru">Password Baru</label>
            <input type="password" id="password_baru" name="password_baru" required>
        </div>

        <div class="form-group">
            <label for="password_baru_confirmation">Konfirmasi Password Baru</label>
            <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" required>
        </div>

        <button type="submit">Ubah Password</button>
    </form>

    <a href="{{ route('login') }}" class="back-login">
        Kembali ke Login
    </a>
</div>

</body>
</html>
