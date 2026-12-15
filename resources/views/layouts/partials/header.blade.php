<header class="topbar" data-testid="dashboard-topbar">
    <button class="mobile-menu" id="mobileMenu" type="button" aria-label="Buka menu">
        <svg viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <div class="breadcrumb" data-testid="breadcrumb">
        <span>RUPARUPAMA</span><b>/</b><strong>@yield('breadcrumb', 'DASHBOARD')</strong>
    </div>

    <label class="global-search" data-testid="global-search">
        <svg viewBox="0 0 24 24">
            <circle cx="10.8" cy="10.8" r="6.8" />
            <path d="m16 16 5 5" />
        </svg>
        <input id="globalSearch" type="search" placeholder="Cari kode aset, nama, NIM..."
            aria-label="Cari kode aset, nama, NIM" />
    </label>

    <div class="topbar-actions">
        <label class="role-select">
            <span>PERAN</span>
            <select id="roleSelect" aria-label="Pilih peran">
                <option>Admin BaaK</option>
                <option>Petugas Inventaris</option>
                <option>Pimpinan</option>
            </select>
        </label>

        <div class="notification-wrap">
            <button class="icon-button notification-button" id="notificationButton" type="button"
                aria-label="Notifikasi" data-testid="notification-button">
                <svg viewBox="0 0 24 24">
                    <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
                </svg>
                <i></i>
            </button>
            <div class="notification-popover hidden" id="notificationPopover">
                <strong>Notifikasi</strong>
                <span>18 pengajuan menunggu verifikasi</span>
                <span>3 aset perlu diperiksa</span>
            </div>
        </div>

        <button class="scan-top-button" id="scanTopButton" type="button" data-testid="scan-top-button">
            <svg viewBox="0 0 24 24">
                <path
                    d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
            </svg>
            Scan QR
        </button>

        <div class="profile-dropdown-container" style="position: relative; display: inline-block;">
            <button class="profile-button" id="profileButton" type="button" aria-label="Buka menu profil"
                data-testid="profile-button"
                style="cursor: pointer; display: flex; align-items: center; gap: 10px; background: transparent; border: none;">
                <span class="avatar">
                    {{ collect(explode(' ', auth()->user()->name))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('') }}
                </span>
                <span
                    style="display: flex; flex-direction: column; text-align: left; line-height: 1.2; justify-content: center; margin-top: 2px;">
                    <strong
                        style="color: #0f172a; font-size: 0.95rem; font-weight: 600;">{{ auth()->user()->name }}</strong>
                    <small
                        style="color: #64748b; font-size: 0.75rem; font-weight: 500; letter-spacing: 0.5px; margin-top: 3px;">{{ strtoupper(auth()->user()->role) }}</small>
                </span>
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                    <path d="m7 10 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <div id="profileDropdownMenu"
                style="display: none; position: absolute; right: 0; top: 110%; background: #ffffff; min-width: 160px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px; overflow: hidden; z-index: 1000; padding: 6px 0;">
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit"
                        style="width: 100%; text-align: left; background: none; border: none; padding: 10px 16px; color: #ef4444; font-size: 0.9rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 8px;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='transparent'">
                        <svg viewBox="0 0 24 24"
                            style="width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2;">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>

        <div class="profile-menu hidden" id="profileMenu">
            <strong>{{ collect(explode(' ', auth()->user()->name))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('') }}</strong>
            <button type="button" id="profileSettings">Pengaturan akun</button>
            <button type="button" id="profileLogout">Keluar demo</button>
        </div>
    </div>
</header>