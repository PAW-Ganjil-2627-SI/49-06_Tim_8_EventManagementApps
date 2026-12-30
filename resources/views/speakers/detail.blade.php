@extends('layouts.app')

@section('title', 'Detail Pembicara - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/speaker.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Profil Detail Narasumber</h1>
            <p>Informasi lengkap keahlian, institusi, dan portofolio pembicara.</p>
        </div>
        <a href="{{ route('speakers.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Pembicara</a>
    </div>

    <div class="speaker-panel">
        <div class="speaker-detail-title">{{ $speaker->name }}</div>

        <p class="speaker-detail-row">
            <strong>Bidang Keahlian:</strong><br>
            {{ $speaker->expertise }}
        </p>

        <p class="speaker-detail-row">
            <strong>Riwayat Institusi:</strong><br>
            {{ $speaker->institution }}
        </p>

        <p class="speaker-detail-row">
            <strong>Tautan Portofolio:</strong><br>
            @if ($speaker->portfolio_link)
                <a href="{{ $speaker->portfolio_link }}" target="_blank" rel="noopener noreferrer">{{ $speaker->portfolio_link }}</a>
            @else
                <span style="color: #64748b;">Belum tersedia</span>
            @endif
        </p>
    </div>
@endsection