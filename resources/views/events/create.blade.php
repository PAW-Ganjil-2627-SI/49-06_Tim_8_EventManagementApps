@extends('layouts.app')

@section('title', 'Tambah Event Baru - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/event.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Formulir Tambah Event Baru</h1>
            <p>Isi rincian informasi event dan silabus materi kegiatan.</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Event</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="event-card">
        <form action="{{ route('events.store') }}" method="POST">
            @csrf

            <div class="event-form-grid">
                <div class="event-form-group full-width">
                    <label for="judul">Judul Event <span class="required">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Bootcamp Laravel Web Development" required>
                </div>

                <div class="event-form-group full-width">
                    <label for="speaker_id">Pembicara Utama</label>
                    <select id="speaker_id" name="speaker_id">
                        <option value="">-- Pilih Pembicara Utama --</option>
                        @foreach ($speakers as $speaker)
                            <option value="{{ $speaker->id }}" {{ old('speaker_id') == $speaker->id ? 'selected' : '' }}>
                                {{ $speaker->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="event-form-group">
                    <label for="kategori">Kategori <span class="required">*</span></label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Sports" {{ old('kategori') == 'Sports' ? 'selected' : '' }}>Sports</option>
                        <option value="Technology" {{ old('kategori') == 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Workshop" {{ old('kategori') == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                        <option value="Seminar" {{ old('kategori') == 'Seminar' ? 'selected' : '' }}>Seminar</option>
                    </select>
                </div>

                <div class="event-form-group">
                    <label for="durasi">Durasi Sesi <span class="required">*</span></label>
                    <input type="text" id="durasi" name="durasi" value="{{ old('durasi') }}" placeholder="Contoh: 240 Menit" required>
                </div>

                <div class="event-form-group full-width">
                    <label for="deskripsi">Deskripsi Event <span class="required">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan ringkasan agenda event..." required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="event-form-group full-width">
                    <label for="materi">Materi / Silabus (Pisahkan dengan baris baru) <span class="required">*</span></label>
                    <textarea id="materi" name="materi" rows="4" placeholder="1. Pengenalan Materi&#10;2. Studi Kasus&#10;3. Sesi Diskusi" required>{{ old('materi') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Event</button>
                <button type="reset" class="btn btn-light">Reset Form</button>
            </div>
        </form>
    </div>
@endsection