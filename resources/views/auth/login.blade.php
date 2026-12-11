<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengelolaan Event & Workshop</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <header class="main-header">
        <h1>Sistem Pengelolaan Event & Workshop</h1>
        <p>Silakan masuk untuk mengakses 4 modul terintegrasi (Kelompok 8 - SI-49-06)</p>
    </header>

    <main class="container" style="max-width: 480px;">
        <section class="form-card">
            <h2 style="margin-bottom: 10px;">Login Akun</h2>
            <p class="subtitle" style="margin-bottom: 18px;">Gunakan email & password terdaftar untuk masuk.</p>

            @if ($errors->any())
                <div style="background: #fee2e2; color: #b91c1c; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; font-size: 13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@gmail.com" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 18px;">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="password123" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
            </form>

            <div style="text-align: center; margin-top: 14px; font-size: 13px; color: #64748b;">
                Belum punya akun? <a href="{{ route('register') }}" style="color: #2563eb; font-weight: bold;">Daftar di sini</a>
            </div>
        </section>
    </main>
</body>
</html>