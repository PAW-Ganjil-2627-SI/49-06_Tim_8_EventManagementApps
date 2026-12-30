@extends('layouts.app')

@section('title', 'Informasi Tiket & Kategori Event')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tiket.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Kategori &amp; Harga Tiket Event</h1>
            <p>Pilih kategori tiket yang sesuai dengan kebutuhan Anda untuk menghadiri workshop dan seminar kami.</p>
        </div>
    </div>

    <div class="tiket-grid">
        <!-- Paket Early Bird -->
        <div class="tiket-package-card">
            <div>
                <div class="tiket-package-header">
                    <h3 class="tiket-package-title">Early Bird</h3>
                </div>
                <div class="tiket-price">Rp 150.000</div>
                <ul class="benefit-list">
                    <li>Akses Seluruh Sesi Workshop</li>
                    <li>E-Sertifikat Kehadiran</li>
                    <li>Modul &amp; Materi Pembicara</li>
                    <li>Kuota Terbatas (50 Kursi)</li>
                </ul>
            </div>
        </div>

        <!-- Paket Regular -->
        <div class="tiket-package-card featured">
            <div>
                <div class="tiket-package-header">
                    <h3 class="tiket-package-title">Regular</h3>
                </div>
                <div class="tiket-price">Rp 250.000</div>
                <ul class="benefit-list">
                    <li>Akses Seluruh Sesi Workshop</li>
                    <li>E-Sertifikat Kehadiran</li>
                    <li>Modul &amp; Materi Pembicara</li>
                    <li>Goodie Bag &amp; Merchandise</li>
                    <li>Makan Siang &amp; Snack</li>
                </ul>
            </div>
        </div>

        <!-- Paket VIP -->
        <div class="tiket-package-card">
            <div>
                <div class="tiket-package-header">
                    <h3 class="tiket-package-title">VIP Pass</h3>
                </div>
                <div class="tiket-price">Rp 500.000</div>
                <ul class="benefit-list">
                    <li>Tempat Duduk Baris Depan</li>
                    <li>Meet &amp; Greet Pembicara</li>
                    <li>E-Sertifikat Spesial VIP</li>
                    <li>Exclusive VIP Merchandise</li>
                    <li>Makan Siang VIP &amp; Lounge</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tiket-cta">
        <a href="{{ route('tiket.kelola') }}" class="btn btn-primary">Lanjut Memilih Tiket &rarr;</a>
    </div>
@endsection