<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sports Venue</title>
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
                <h2>Login</h2>
                <p>Masuk untuk mengakses sistem</p>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">

                @csrf

                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required>

                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Masukkan password"
                       required>

                <button type="submit">Login</button>

            </form>

            <div class="auth-footer">
                Belum punya akun?
                <a href="{{ route('register') }}">Register</a>
            </div>

        </div>

    </div>

</body>
</html>