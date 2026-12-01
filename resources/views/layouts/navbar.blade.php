<nav>
    <div class="container nav-content" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div style="display: flex; gap: 25px; flex-wrap: wrap;">
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ url('/topik') }}" class="{{ request()->is('topik*') ? 'active' : '' }}">Topik Penelitian</a>
            <a href="{{ url('/dosen') }}" class="{{ request()->is('dosen*') ? 'active' : '' }}">Data Dosen</a>
            <a href="{{ url('/mahasiswa') }}" class="{{ request()->is('mahasiswa*') ? 'active' : '' }}">Data Mahasiswa</a>
        </div>

        @auth
            <div style="color: #333; font-size: 15px; font-weight: 500;">
                <span>Halo, <strong>{{ auth()->user()->name }}</strong></span>
                (<span style="background: rgba(0, 0, 0, 0.1); padding: 2px 6px; border-radius: 4px; text-transform: uppercase; font-size: 12px;">{{ auth()->user()->role ?? 'admin' }}</span>)
            </div>
        @endauth
    </div>
