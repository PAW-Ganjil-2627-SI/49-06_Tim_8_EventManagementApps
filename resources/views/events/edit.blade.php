@extends('layouts.app')

@section('title', 'Master Event - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/event.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Daftar Event Terdaftar</h1>
            <p>Menampilkan seluruh agenda event, materi, dan durasi sesi.</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-primary">+ Tambah Event Baru</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="event-card" style="margin-bottom: 20px;">
        <h3 style="margin-bottom: 12px; font-size: 16px;">Ringkasan Jumlah Event per Pembicara</h3>
        <div class="table-responsive">
            <table class="event-table">
                <thead>
                    <tr>
                        <th>Nama Pembicara</th>
                        <th>Institusi</th>
                        <th>Jumlah Event</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ringkasan as $s)
                        <tr>
                            <td class="font-bold">{{ $s->name }}</td>
                            <td>{{ $s->institution }}</td>
                            <td>{{ $s->events_count }} Event</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #64748b; padding: 16px;">
                                Belum ada data pembicara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="event-card">
        <div class="table-responsive">
            <table class="event-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Event</th>
                        <th>Pembicara Utama</th>
                        <th>Kategori</th>
                        <th>Deskripsi Event</th>
                        <th>Materi</th>
                        <th>Durasi Sesi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $index => $event)
                        @php
                            $materi_list = array_filter(array_map('trim', explode("\n", $event->materi)));
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-bold">{{ $event->judul }}</td>
                            <td>{{ $event->speaker->name ?? 'Belum ditentukan' }}</td>
                            <td><span class="badge-category">{{ $event->kategori }}</span></td>
                            <td>{{ $event->deskripsi }}</td>
                            <td>
                                <ul>
                                    @foreach ($materi_list as $m)
                                        <li>{{ $m }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>{{ $event->durasi }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    @if (auth()->check() && auth()->user()->role == 'admin')
                                        <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #64748b; padding: 24px;">
                                Belum ada data event di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection