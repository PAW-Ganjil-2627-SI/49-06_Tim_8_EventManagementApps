@extends('layouts.app')

@section('title', 'Edit Peserta - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/peserta.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Form Biodata Peserta</h1>
            <p>Perbarui informasi profil dan kontak peserta.</p>
        </div>
        <a href="{{ route('peserta.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Peserta</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="peserta-card">
        <form action="{{ route('peserta.update', $peserta->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="peserta-form-grid">
                <div class="peserta-form-group">
                    <label for="nama_lengkap">Nama Lengkap (Profil Peserta)</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}" required>
                </div>

                <div class="peserta-form-group">
                    <label for="instansi">Asal Instansi / Kampus</label>
                    <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $peserta->instansi) }}" required>
                </div>

                <div class="peserta-form-group">
                    <label for="nomor_kontak">Nomor Kontak (WhatsApp)</label>
                    <input type="text" id="nomor_kontak" name="nomor_kontak" value="{{ old('nomor_kontak', $peserta->nomor_kontak) }}" required>
                </div>

                <div class="peserta-form-group">
                    <label for="email">Email Aktif</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $peserta->email) }}" required>
                </div>
            </div>

            <div class="peserta-form-actions">
                <button type="submit" class="btn btn-primary">Update Biodata</button>
                <a href="{{ route('peserta.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection