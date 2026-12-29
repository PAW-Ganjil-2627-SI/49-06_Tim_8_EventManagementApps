@extends('layouts.app')

@section('title', 'Login - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Login Akun</h2>
        <p class="auth-sub">Gunakan email &amp; password terdaftar untuk mengakses 4 modul.</p>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="auth-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@gmail.com" required autofocus>
            </div>

            <div class="auth-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="password123" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <div class="auth-links">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>

        <div class="auth-links" style="margin-top: 8px;">
            <a href="{{ route('speakers.index') }}" style="color: #475569; font-weight: 500;">
                Lanjut sebagai Guest (Lihat Pembicara &amp; Tiket)
            </a>
        </div>
    </div>
</div>
@endsection