@extends('layouts.app')

@section('title', 'Peserta & Biodata - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/peserta.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Manajemen Data Peserta</h1>
            <p>Kelola daftar peserta, asal instansi, kontak, dan email aktif.</p>
        </div>
        <a href="{{ route('peserta.create') }}" class="btn btn-primary">+ Tambah Peserta Baru</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="peserta-card">
        <div class="table-responsive">
            <table class="peserta-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Profil Peserta (Nama)</th>
                        <th>Asal Instansi / Kampus</th>
                        <th>Nomor Kontak</th>
                        <th>Email Aktif</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="peserta-name">{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->instansi }}</td>
                            <td>{{ $item->nomor_kontak }}</td>
                            <td>{{ $item->email }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('peserta.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('peserta.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                            <td colspan="6" style="text-align: center; color: #64748b; padding: 24px;">
                                Belum ada data peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection