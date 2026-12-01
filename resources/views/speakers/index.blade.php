<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Pembicara - Event & Workshop</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Narasumber & Speaker</h1>
        <p>Sistem Pengelolaan Event & Workshop</p>

        <div style="margin-top: 0.8rem; font-size: 0.9rem;">
            @auth
                Login sebagai: <strong>{{ auth()->user()->name }}</strong> 
                (Role: <span style="text-transform: uppercase; color: #f1c40f; font-weight: bold;">{{ auth()->user()->role }}</span>)

                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin-left: 1rem;">
                    @csrf
                    <button type="submit" style="background: #e74c3c; color: white; border: none; padding: 0.3rem 0.8rem; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">Logout</button>
                </form>
            @else
                <span>Status: <strong>Guest (Tamu)</strong></span>
                <a href="{{ route('login') }}" style="background: #3498db; color: white; padding: 0.3rem 0.8rem; border-radius: 4px; text-decoration: none; margin-left: 1rem; font-size: 0.8rem;">Login</a>
            @endauth
        </div>
    </header>

    <main>
        @auth
        <div style="text-align: right; margin-bottom: 1rem;">
            <a href="{{ route('speakers.create') }}" class="btn" style="background-color: #27ae60;">+ Tambah Pembicara</a>
        </div>
        @endauth
        
        <div class="card-container">
            @foreach($speakers as $speaker)
                <div class="card">
                    <h3>{{ $speaker->name }}</h3>
                    <p><strong>Keahlian:</strong> {{ $speaker->expertise }}</p>
                    <p><strong>Institusi:</strong> {{ $speaker->institution }}</p>
                    
                    <div style="display: flex; gap: 0.5rem; justify-content: center; margin-top: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('speakers.detail', $speaker->id) }}" class="btn">Lihat Profil</a>

                    {{-- Tombol Edit HANYA MUNCUL jika user sudah login (Admin / Staff) --}}
                    @auth
                        <a href="{{ route('speakers.edit', $speaker->id) }}" class="btn" style="background-color: #f39c12;">Edit</a>

                        {{-- Tombol Hapus HANYA MUNCUL jika role-nya admin --}}
                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('speakers.destroy', $speaker->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background-color: #e74c3c; border: none; cursor: pointer;">Hapus</button>
                            </form>
                        @endif
                    @endauth
                </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer>
        <p>Dibuat oleh: Salsabila Nastitihani | NIM: 102022500293 | Kelas: SI4906</p>
        <p>Kelompok: 8 | Modul: Modul Pembicara / Speaker</p>
    </footer>
</body>
</html>