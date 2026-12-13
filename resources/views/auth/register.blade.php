<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sports Venue</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="auth-container">

        <div class="header">
            <h1>Sports Venue</h1>
            <p>Sports Venue Management System</p>
        </div>

        <div class="form-card">

            <div class="auth-header">
                <h2>Register</h2>
                <p>Buat akun baru untuk mengakses sistem</p>
            </div>

            @if($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">

                @csrf

                <label>Nama Lengkap</label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>

                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required>

                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       required>

                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="Masukkan ulang password"
                       required>

                <button type="submit">Register</button>

            </form>

            <div class="auth-footer">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login</a>
            </div>

        </div>

    </div>

</body>
</html>