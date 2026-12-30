@extends('layouts.app')

@section('title', 'Edit Pembicara - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/speaker.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Data Narasumber</h1>
            <p>Perbarui informasi profil pembicara.</p>
        </div>
        <a href="{{ route('speakers.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Pembicara</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="speaker-panel">
        <form action="{{ route('speakers.update', $speaker->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="speaker-form-group">
                <label for="name">Nama Lengkap &amp; Gelar</label>
                <input type="text" id="name" name="name" value="{{ old('name', $speaker->name) }}" required>
            </div>

            <div class="speaker-form-group">
                <label for="expertise">Bidang Keahlian</label>
                <textarea id="expertise" name="expertise" rows="3" required>{{ old('expertise', $speaker->expertise) }}</textarea>
            </div>

            <div class="speaker-form-group">
                <label for="institution">Institusi</label>
                <input type="text" id="institution" name="institution" value="{{ old('institution', $speaker->institution) }}" required>
            </div>

            <div class="speaker-form-group">
                <label for="portfolio_link">Tautan Portofolio</label>
                <input type="text" id="portfolio_link" name="portfolio_link" value="{{ old('portfolio_link', $speaker->portfolio_link) }}">
            </div>

            <div class="speaker-form-actions">
                <button type="submit" class="btn btn-primary">Perbarui Data</button>
                <a href="{{ route('speakers.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection