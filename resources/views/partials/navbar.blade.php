<nav style="background: #0f172a; color: #f8fafc; padding: 10px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid #334155; font-family: Arial, sans-serif; font-size: 14px; width: 100%;">
    <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
        <span style="font-weight: bold; color: #38bdf8;">Event & Workshop (Kelompok 8 - SI-49-06)</span>
        <a href="{{ route('events.index') }}" style="color: {{ request()->routeIs('events.*') ? '#38bdf8' : '#e2e8f0' }}; text-decoration: none; font-weight: {{ request()->routeIs('events.*') ? 'bold' : 'normal' }};">Master Event</a>
        <a href="{{ route('speakers.index') }}" style="color: {{ request()->routeIs('speakers.*') ? '#38bdf8' : '#e2e8f0' }}; text-decoration: none; font-weight: {{ request()->routeIs('speakers.*') ? 'bold' : 'normal' }};">Pembicara</a>
        <a href="{{ route('tiket.index') }}" style="color: {{ request()->routeIs('tiket.*') ? '#38bdf8' : '#e2e8f0' }}; text-decoration: none; font-weight: {{ request()->routeIs('tiket.*') ? 'bold' : 'normal' }};">Tiket & Kategori</a>
        <a href="{{ route('peserta.index') }}" style="color: {{ request()->routeIs('peserta.*') ? '#38bdf8' : '#e2e8f0' }}; text-decoration: none; font-weight: {{ request()->routeIs('peserta.*') ? 'bold' : 'normal' }};">Peserta & Biodata</a>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
        @auth
            <span style="font-size: 13px; color: #cbd5e1;">
                <strong>{{ auth()->user()->nama }}</strong>
                <span style="background: #1e3a8a; color: #e0e7ff; padding: 2px 6px; border-radius: 4px; font-size: 11px; text-transform: uppercase; margin-left: 4px;">{{ auth()->user()->role }}</span>
            </span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" style="background: #ef4444; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;">Logout</button>
            </form>
        @else
            <span style="font-size: 13px; color: #94a3b8;">Guest</span>
            <a href="{{ route('login') }}" style="background: #2563eb; color: white; padding: 4px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;">Login</a>
        @endauth
    </div>
</nav>
