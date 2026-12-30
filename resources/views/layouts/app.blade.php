<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengelolaan Event & Workshop')</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    @stack('styles')
</head>
<body>
@auth
    <div class="app-shell">
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <aside class="sidebar" id="appSidebar">
            <div>
                <div class="sidebar-brand">
                    <div>
                        <div class="sidebar-brand-title">Event &amp; Workshop</div>
                        <div class="sidebar-brand-sub">Kelompok 8 &bull; SI-49-06</div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <a href="{{ route('events.index') }}" class="nav-item {{ request()->routeIs('events.*') ? 'active' : '' }}">
                        Master Event
                    </a>
                    <a href="{{ route('speakers.index') }}" class="nav-item {{ request()->routeIs('speakers.*') ? 'active' : '' }}">
                        Pembicara / Speaker
                    </a>
                    <a href="{{ route('tiket.index') }}" class="nav-item {{ request()->routeIs('tiket.index') ? 'active' : '' }}">
                        Katalog Tiket
                    </a>
                    <a href="{{ route('tiket.kelola') }}" class="nav-item {{ request()->routeIs('tiket.kelola') ? 'active' : '' }}">
                        Kelola Tiket
                    </a>
                    <a href="{{ route('peserta.index') }}" class="nav-item {{ request()->routeIs('peserta.*') ? 'active' : '' }}">
                        Peserta &amp; Biodata
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="user-box">
                    <div style="color: #94a3b8; font-size: 11px;">Login sebagai:</div>
                    <div style="font-weight: 700; color: #ffffff;">{{ auth()->user()->nama ?? auth()->user()->name }}</div>
                    <span class="user-role-badge">{{ auth()->user()->role }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-block btn-sm">Logout</button>
                </form>
            </div>
        </aside>

        <div class="main-wrapper">
            <div class="topbar-mobile">
                <span style="font-weight: 700; font-size: 15px;">Event &amp; Workshop</span>
                <button type="button" class="hamburger-btn" onclick="toggleSidebar()">&#9776; Menu</button>
            </div>

            <main class="page-content">
                @yield('content')
            </main>

            <footer class="app-footer">
                &copy; {{ date('Y') }} Sistem Pengelolaan Event &amp; Workshop &mdash; Kelompok 8 (SI-49-06)
            </footer>
        </div>
    </div>
@else
    <div style="min-height: 100vh; display: flex; flex-direction: column;">
        <nav class="guest-navbar">
            <div class="guest-nav-links">
                <span style="font-weight: 800; color: #0f172a; font-size: 16px;">Event &amp; Workshop</span>
                <a href="{{ route('speakers.index') }}" class="{{ request()->routeIs('speakers.*') ? 'active' : '' }}">Pembicara</a>
                <a href="{{ route('tiket.index') }}" class="{{ request()->routeIs('tiket.*') ? 'active' : '' }}">Tiket &amp; Kategori</a>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 13px; color: #64748b;">Status: <strong>Guest</strong></span>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
            </div>
        </nav>

        <main class="page-content">
            @yield('content')
        </main>

        <footer class="app-footer">
            &copy; {{ date('Y') }} Sistem Pengelolaan Event &amp; Workshop &mdash; Kelompok 8 (SI-49-06)
        </footer>
    </div>
@endauth

<script>
    function toggleSidebar() {
        document.getElementById('appSidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }
</script>
</body>
</html>