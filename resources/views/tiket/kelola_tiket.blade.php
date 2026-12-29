@extends('layouts.app')

@section('title', 'Pengelolaan Tiket - Sistem Pengelolaan Event & Workshop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tiket.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Sistem Pengelolaan Tiket &amp; Kategori</h1>
            <p>Modul transaksi tiket &mdash; pengelolaan pemesanan &amp; kuota.</p>
        </div>
        <a href="{{ route('tiket.index') }}" class="btn btn-secondary">&larr; Kembali ke Katalog</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="tiket-card-panel">
        <h2>Tipe Tiket, Harga, Kuota &amp; Benefit</h2>
        <div class="tiket-grid">
            <div class="tiket-package-card" style="background: #f8fafc;">
                <div>
                    <h3 class="tiket-package-title">Early Bird</h3>
                    <div class="tiket-price">Rp 150.000</div>
                    <span class="tiket-quota">Kuota: <strong>50 Kursi</strong></span>
                    <ul class="benefit-list">
                        <li>Akses Sesi Utama</li>
                        <li>E-Certificate</li>
                        <li>Snack Box</li>
                    </ul>
                </div>
            </div>

            <div class="tiket-package-card" style="background: #f8fafc;">
                <div>
                    <h3 class="tiket-package-title">Regular</h3>
                    <div class="tiket-price">Rp 250.000</div>
                    <span class="tiket-quota">Kuota: <strong>200 Kursi</strong></span>
                    <ul class="benefit-list">
                        <li>Akses Sesi Utama</li>
                        <li>E-Certificate</li>
                        <li>Lunch Buffet</li>
                        <li>Merchandise Kit</li>
                    </ul>
                </div>
            </div>

            <div class="tiket-package-card" style="background: #f8fafc;">
                <div>
                    <h3 class="tiket-package-title">VIP</h3>
                    <div class="tiket-price">Rp 500.000</div>
                    <span class="tiket-quota">Kuota: <strong>30 Kursi</strong></span>
                    <ul class="benefit-list">
                        <li>VIP Seat &amp; Fast-Track</li>
                        <li>Meet &amp; Greet Speaker</li>
                        <li>Exclusive Lounge</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="tiket-card-panel">
        <h3>Pilih Tiket</h3>
        <form action="{{ route('tiket.store') }}" method="POST">
            @csrf
            <input type="hidden" id="tipeTiketName" name="tipe_tiket_name" value="Regular">

            <div class="tiket-form-grid">
                <div class="tiket-form-group" style="margin-bottom: 0;">
                    <label for="ticketSelect">Tipe Tiket</label>
                    <select id="ticketSelect" name="ticket_select" onchange="updateTicketInfo()">
                        <option value="150000|50">Early Bird</option>
                        <option value="250000|200" selected>Regular</option>
                        <option value="500000|30">VIP</option>
                    </select>
                </div>

                <div class="tiket-form-group" style="margin-bottom: 0;">
                    <label for="ticketPrice">Harga Tiket (Rp)</label>
                    <input type="text" id="ticketPrice" value="250.000" readonly>
                </div>

                <div class="tiket-form-group" style="margin-bottom: 0;">
                    <label for="ticketQuota">Kuota Tersedia</label>
                    <input type="text" id="ticketQuota" value="200 Kursi" readonly>
                </div>
            </div>

            <div class="tiket-form-group">
                <label for="nama_lengkap">Masukkan Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Contoh: Muhammad Revaldi" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Tiket dan Bayar</button>
        </form>
    </div>

    <div class="tiket-card-panel">
        <h3>Daftar Pemesanan Tiket</h3>
        <div class="table-responsive">
            <table class="tiket-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td style="font-weight: 600;">{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->tipe_tiket }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                @if (auth()->user()->role == 'admin')
                                    <form action="{{ route('tiket.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @else
                                    <span class="no-access-text">Tidak Ada Akses Hapus</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; padding: 20px;">
                                Belum ada transaksi pemesanan tiket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function updateTicketInfo() {
            const select = document.getElementById('ticketSelect');
            const selectedOptionText = select.options[select.selectedIndex].text;
            const [price, quota] = select.value.split('|');

            document.getElementById('ticketPrice').value = new Intl.NumberFormat('id-ID').format(price);
            document.getElementById('ticketQuota').value = quota + ' Kursi';
            document.getElementById('tipeTiketName').value = selectedOptionText;
        }
    </script>
@endsection