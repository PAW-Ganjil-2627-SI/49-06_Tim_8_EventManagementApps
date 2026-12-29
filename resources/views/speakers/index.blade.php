@extends('layouts.app')

@section('title', 'Pembicara & Speaker - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/speaker.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Narasumber &amp; Speaker</h1>
            <p>Daftar pembicara resmi untuk agenda event dan workshop.</p>
        </div>

        @auth
            <a href="{{ route('speakers.create') }}" class="btn btn-primary">+ Tambah Pembicara</a>
        @endauth
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($speakers->isEmpty())
        <div class="speaker-empty">
            Belum ada data pembicara yang terdaftar.
        </div>
    @else
        <div class="speaker-grid">
            @foreach ($speakers as $speaker)
                <div class="speaker-card">
                    <div>
                        <h3>{{ $speaker->name }}</h3>
                        <p class="speaker-meta"><strong>Keahlian:</strong> {{ $speaker->expertise }}</p>
                        <p class="speaker-meta"><strong>Institusi:</strong> {{ $speaker->institution }}</p>
                    </div>

                    <div class="speaker-actions">
                        <a href="{{ route('speakers.detail', $speaker->id) }}" class="btn btn-primary btn-sm">Lihat Profil</a>

                        @auth
                            <a href="{{ route('speakers.edit', $speaker->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            @if (auth()->user()->role === 'admin')
                                <form action="{{ route('speakers.destroy', $speaker->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection