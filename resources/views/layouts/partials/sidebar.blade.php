<aside class="app-sidebar" :class="{ 'app-sidebar--open': sidebarOpen }">
    <div class="app-sidebar__brand">
        <div class="app-sidebar__brand-icon">
            <i class="bi bi-book-half text-white"></i>
        </div>
        <div class="app-sidebar__brand-text">
            Perpus<span style="color: var(--clr-accent-light)">Ku</span>
            <small>Sistem Manajemen Perpustakaan</small>
        </div>
    </div>

    <nav class="app-sidebar__nav">
        @php
    $dashboardRoute = match(auth()->user()->role) {
        'admin' => route('admin.dashboard'),
        'petugas' => route('petugas.dashboard'),
        'anggota' => route('anggota.dashboard'),
        default => route('dashboard'),
    };
@endphp
<a href="{{ $dashboardRoute }}" class="app-nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2-fill"></i> Dashboard
</a>
        @if (in_array(auth()->user()->role, ['admin', 'petugas']))
            <div class="app-sidebar__section-label">Manajemen</div>

            <a href="{{ route('buku.index') }}" class="app-nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Manajemen Buku
            </a>
            <a href="{{ route('anggota.index') }}" class="app-nav-link {{ request()->routeIs('anggota.index') || request()->routeIs('anggota.create') || request()->routeIs('anggota.edit') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Manajemen Anggota
            </a>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('user.index') }}" class="app-nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Manajemen Pengguna
                </a>
            @endif

            <div class="app-sidebar__section-label">Transaksi</div>

            <a href="{{ route('peminjaman.index') }}" class="app-nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-journal-arrow-up"></i> Peminjaman
            </a>
            <a href="{{ route('pengembalian.index') }}" class="app-nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                <i class="bi bi-journal-arrow-down"></i> Pengembalian
            </a>

            <div class="app-sidebar__section-label">Laporan</div>

            <a href="{{ route('laporan.index') }}" class="app-nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
            </a>
        @endif

        @if (auth()->user()->role === 'anggota')
            <div class="app-sidebar__section-label">Perpustakaan</div>

            <a href="{{ route('anggota.katalog') }}" class="app-nav-link {{ request()->routeIs('anggota.katalog') ? 'active' : '' }}">
                <i class="bi bi-search"></i> Katalog Buku
            </a>
        @endif
    </nav>

    <div class="app-sidebar__footer">
        <div class="app-sidebar__user-badge">
            <i class="bi bi-person-circle"></i>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>
</aside>