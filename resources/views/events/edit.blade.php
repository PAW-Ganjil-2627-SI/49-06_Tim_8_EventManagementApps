@extends('layouts.app')

@section('title', 'Edit Event - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/event.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Formulir Edit Event</h1>
            <p>Perbarui rincian informasi event dan silabus materi kegiatan.</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Event</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="event-card">
        <form action="{{ route('events.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="event-form-grid">
                <div class="event-form-group full-width">
                    <label for="judul">Judul Event <span class="required">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $event->judul) }}" required>
                </div>

                <div class="event-form-group">
                    <label for="kategori">Kategori <span class="required">*</span></label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Sports" {{ old('kategori', $event->kategori) == 'Sports' ? 'selected' : '' }}>Sports</option>
                        <option value="Technology" {{ old('kategori', $event->kategori) == 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Workshop" {{ old('kategori', $event->kategori) == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                        <option value="Seminar" {{ old('kategori', $event->kategori) == 'Seminar' ? 'selected' : '' }}>Seminar</option>
                    </select>
                </div>

                <div class="event-form-group">
                    <label for="durasi">Durasi Sesi <span class="required">*</span></label>
                    <input type="text" id="durasi" name="durasi" value="{{ old('durasi', $event->durasi) }}" required>
                </div>

                <div class="event-form-group full-width">
                    <label for="deskripsi">Deskripsi Event <span class="required">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                </div>

                <div class="event-form-group full-width">
                    <label for="materi">Materi / Silabus (Pisahkan dengan baris baru) <span class="required">*</span></label>
                    <textarea id="materi" name="materi" rows="4" required>{{ old('materi', $event->materi) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Event</button>
                <a href="{{ route('events.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection