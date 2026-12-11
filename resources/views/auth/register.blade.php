<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Pengelolaan Event & Workshop</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <header class="main-header">
        <h1>Registrasi Akun Baru</h1>
        <p>Sistem Pengelolaan Event & Workshop</p>
    </header>

    <main class="container" style="max-width: 460px;">
        <section class="form-card">
            @if ($errors->any())
                <div style="background: #fee2e2; color: #b91c1c; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; font-size: 13px;">
                    <ul style="margin-left: 16px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="form-group" style="margin-bottom: 18px;">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar Sekarang</button>
            </form>

            <div style="text-align: center; margin-top: 14px; font-size: 13px; color: #64748b;">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: #2563eb; font-weight: bold;">Masuk di sini</a>
            </div>
        </section>
    </main>
</body>
</html>
