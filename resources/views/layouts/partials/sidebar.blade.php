@php
    $role = strtolower((string) (auth()->user()->role ?? 'peminjam'));
    $initials = collect(explode(' ', auth()->user()->name ?? 'User'))
        ->filter()
        ->map(fn($seg) => mb_substr($seg, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<aside class="sidebar" id="sidebar" data-testid="dashboard-sidebar">
    <div class="sidebar-brand" data-testid="dashboard-brand">
        <div class="brand-logo" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M8 3.5h8M5.5 7v10A1.5 1.5 0 0 0 7 18.5h10a1.5 1.5 0 0 0 1.5-1.5V7M8 7v4h8V7M9 15h6" />
            </svg>
        </div>
        <div><strong>Ruparupama</strong><span>INVENTARIS <b>&amp;</b> ASET</span></div>
    </div>

    <nav class="sidebar-nav" aria-label="Navigasi dashboard">
        <div class="nav-group">
            <p class="nav-label">UTAMA</p>
            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                class="nav-item {{ request()->routeIs('dashboard') || request()->routeIs('*.dashboard') ? 'active' : '' }}"
                data-nav="Dashboard" data-testid="nav-dashboard">
                <svg viewBox="0 0 24 24">
                    <rect x="4" y="4" width="6" height="6" />
                    <rect x="14" y="4" width="6" height="6" />
                    <rect x="4" y="14" width="6" height="6" />
                    <rect x="14" y="14" width="6" height="6" />
                </svg>
                <span>Dashboard {{ $initials }}</span>
            </a>
        </div>

        @if (in_array($role, ['admin', 'petugas', 'peminjam'], true))
            <div class="nav-group">
                <p class="nav-label">INVENTARIS</p>
                <a href="{{ route('assets.index') }}"
                    class="nav-item {{ request()->routeIs('assets.*') || request()->routeIs('admin.asset.*') ? 'active' : '' }}"
                    data-nav="Data Aset" data-testid="nav-assets">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 9h16v11H4zM7 9V6h10v3M9 13h6" />
                    </svg>
                    <span>Data Aset</span>
                    <em>{{ \App\Models\Asset::count() }}</em>
                </a>

                @if (in_array($role, ['admin', 'petugas'], true))
                    <a href="{{ route('categories.index') }}"
                        class="nav-item {{ request()->routeIs('categories.*') || request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                        data-nav="Kategori" data-testid="nav-categories">
                        <svg viewBox="0 0 24 24">
                            <path d="m20 12-8 8-8-8 8-8 8 8ZM12 10h.01" />
                        </svg>
                        <span>Kategori</span>
                        <em>{{ \App\Models\Category::count() }}</em>
                    </a>

                    <a href="{{ Route::has('scan.index') ? route('scan.index') : route('admin.scan.index') }}"
                        class="nav-item nav-scan {{ request()->routeIs('scan.*') || request()->routeIs('admin.scan.*') ? 'active' : '' }}"
                        data-nav="Scan QR" data-testid="nav-scan-qr">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
                        </svg>
                        <span>Scan QR</span>
                    </a>
                @endif
            </div>
        @endif

        <div class="nav-group">
            <p class="nav-label">PEMINJAMAN</p>
            <a href="{{ route('admin.pengajuan.index') }}"
                class="nav-item {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}"
                data-nav="Pengajuan & Verifikasi" data-testid="nav-requests">
                <svg viewBox="0 0 24 24">
                    <path d="M4 9h16v11H4zM7 9V6h10v3M9 13h6" />
                </svg>
                <span>{{ $role === 'peminjam' ? 'Pengajuan Saya' : 'Pengajuan & Verifikasi' }}</span>
                <em>{{ \App\Models\Loan::where('status', 'menunggu')->count() }}</em>
            </a>

            @if (in_array($role, ['admin', 'petugas'], true))
                <a href="{{ Route::has('admin.pengembalian.index') ? route('admin.pengembalian.index') : route('admin.pengajuan.index', ['status' => 'dipinjam']) }}"
                    class="nav-item {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}"
                    data-nav="Pengembalian" data-testid="nav-returns">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 12a8 8 0 1 0 2.3-5.7M4 5v6h6" />
                    </svg>
                    <span>Pengembalian</span>
                </a>
            @endif

            <a href="{{ route('admin.denda.index') }}"
                class="nav-item {{ request()->routeIs('admin.denda.*') ? 'active' : '' }}" data-nav="Denda & Tarif"
                data-testid="nav-fines">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="8" />
                    <path
                        d="M12 7v10M15 9.5c-.7-.7-1.6-1-3-1-1.6 0-2.5.7-2.5 1.8 0 2.7 5.5 1 5.5 3.7 0 1.2-1 2-3 2-1.3 0-2.3-.3-3-.9" />
                </svg>
                <span>{{ $role === 'peminjam' ? 'Denda Saya' : 'Denda & Tarif' }}</span>
                <em>{{ \App\Models\Fines::where('status_bayar', 'belum_bayar')->count() }}</em>
            </a>
        </div>

        @if (in_array($role, ['admin', 'petugas'], true))
            <div class="nav-group">
                <p class="nav-label">SISTEM</p>
                <a href="{{ route('admin.rekap.index') }}"
                    class="nav-item {{ request()->routeIs('admin.rekap.*') ? 'active' : '' }}" data-nav="Rekap & Laporan"
                    data-testid="nav-reports">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 20V9M10 20V4M16 20v-7M22 20H2" />
                    </svg>
                    <span>Rekap &amp; Laporan</span>
                </a>

                @if ($role === 'admin')
                    <a href="{{ route('admin.pengguna.index') }}"
                        class="nav-item {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                        data-nav="Pengguna & Peran" data-testid="nav-users">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="3" />
                            <path d="M5 20c.7-3.5 2.9-5.5 7-5.5s6.3 2 7 5.5" />
                        </svg>
                        <span>Pengguna &amp; Peran</span>
                        <em>{{ \App\Models\User::count() }}</em>
                    </a>
                @endif
            </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <p><i></i> Laravel 11 · v1.4.2</p>
        <span>Universitas Ruparupama</span>
        <span>Gd. Rektorat Lt. 3, Bandung</span>
    </div>
</aside>