@extends('layouts.app')

@section('content')
    <style>
        .pg-page {
            --bg-page: #f3f6f5;
            --bg-card: #ffffff;
            --bg-soft: #f8faf9;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --accent-green: #0f766e;
            --accent-green-dark: #115e59;
            --accent-purple: #6d28d9;
            --accent-purple-bg: #f3e8ff;
            --accent-red: #dc2626;
            --accent-red-bg: #fef2f2;

            background-color: var(--bg-page);
            color: var(--text-main);
            padding: 20px 24px 36px;
            min-height: calc(100vh - 64px);
        }

        .pg-page,
        .pg-page * {
            box-sizing: border-box;
        }

        .pg-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .pg-alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .pg-alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .pg-alert-error {
            background-color: var(--accent-red-bg);
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .pg-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 20px;
        }

        .pg-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .pg-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 10px;
        }

        .pg-title {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-main);
        }

        .pg-subtitle-meta {
            font-size: 13px;
            color: var(--text-muted);
        }

        .pg-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .pg-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 15px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .pg-btn-outline {
            background-color: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .pg-btn-outline:hover {
            background-color: var(--bg-soft);
        }

        .pg-btn-primary {
            background-color: var(--accent-green);
            color: #ffffff;
            border: 1px solid var(--accent-green);
        }

        .pg-btn-primary:hover {
            background-color: var(--accent-green-dark);
        }

        .pg-role-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .pg-role-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 16px 18px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .pg-role-card.is-active {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.12);
        }

        .pg-role-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .pg-role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            background-color: var(--accent-purple-bg);
            color: var(--accent-purple);
        }

        .pg-role-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background-color: currentColor;
        }

        .pg-role-count {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .pg-role-desc {
            margin: 0;
            font-size: 12px;
            line-height: 1.45;
            color: var(--text-muted);
        }

        .pg-table-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
        }

        .pg-filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-color);
            background-color: var(--bg-card);
        }

        .pg-filter-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .pg-search-wrap {
            position: relative;
            width: 260px;
            max-width: 100%;
        }

        .pg-search-input {
            width: 100%;
            height: 36px;
            padding: 0 12px;
            font-size: 13px;
            color: var(--text-main);
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 9px;
        }

        .pg-search-input:focus {
            outline: none;
            border-color: var(--accent-green);
        }

        .pg-select {
            height: 36px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-main);
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 9px;
            cursor: pointer;
        }

        .pg-filter-hint {
            font-size: 12px;
            color: var(--text-muted);
        }

        .pg-table-wrap {
            overflow-x: auto;
        }

        .pg-page table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .pg-page th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
            background-color: var(--bg-soft);
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }

        .pg-page td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }

        .pg-page tbody tr:hover {
            background-color: #fafcfb;
        }

        .pg-user-name {
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.3;
        }

        .pg-user-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
            line-height: 1.35;
        }

        .pg-badge-role {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            background-color: var(--accent-purple-bg);
            color: var(--accent-purple);
            white-space: nowrap;
        }

        .pg-id-type {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .pg-id-num {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-main);
            margin-top: 1px;
        }

        .pg-num-center {
            text-align: center !important;
            font-weight: 600;
        }

        .pg-debt-none {
            color: var(--text-muted);
        }

        .pg-debt-amount {
            font-weight: 700;
            color: var(--accent-red);
            line-height: 1.25;
        }

        .pg-action-cell {
            text-align: right !important;
            white-space: nowrap;
        }

        .pg-btn-sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pg-btn-edit {
            background-color: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .pg-btn-edit:hover {
            background-color: var(--bg-soft);
        }

        .pg-btn-suspend {
            background-color: var(--accent-red-bg);
            color: var(--accent-red);
            border: 1px solid #fecaca;
        }

        .pg-btn-suspend:hover {
            background-color: #fee2e2;
        }

        .pg-btn-activate {
            background-color: #ecfdf5;
            color: var(--accent-green);
            border: 1px solid #a7f3d0;
        }

        .pg-btn-activate:hover {
            background-color: #d1fae5;
        }

        .pg-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .pg-modal-backdrop.is-open {
            display: flex;
        }

        .pg-modal {
            width: 100%;
            max-width: 480px;
            background: var(--bg-card);
            border-radius: 14px;
            border: 1px solid var(--border-color);
            padding: 20px 22px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18);
        }

        .pg-modal-title {
            margin: 0 0 14px;
            font-size: 17px;
            font-weight: 700;
            color: var(--text-main);
        }

        .pg-form-group {
            margin-bottom: 12px;
        }

        .pg-form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .pg-form-control {
            width: 100%;
            height: 36px;
            padding: 0 10px;
            font-size: 13px;
            color: var(--text-main);
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .pg-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        @media (max-width: 960px) {
            .pg-role-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .pg-page {
                padding: 14px;
            }

            .pg-search-wrap {
                width: 100%;
            }
        }
    </style>

    @php
        $users = $users ?? collect();
        $roleCounts = $roleCounts ?? [
            'admin' => $users->where('role', 'admin')->count(),
            'petugas' => $users->where('role', 'petugas')->count(),
            'peminjam' => $users->where('role', 'peminjam')->count(),
        ];
        $activeAccountCount = $activeAccountCount ?? $users->count();
        $currentRole = $currentRole ?? request('role', 'semua');
        $currentStatus = $currentStatus ?? request('status', 'aktif');
        $searchQuery = $searchQuery ?? request('q', '');
    @endphp

    <div class="pg-page">
        <div class="pg-container">
            @if (session('success'))
                <div class="pg-alert pg-alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="pg-alert pg-alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Header Halaman --}}
            <div class="pg-header">
                <div>
                    <div class="pg-eyebrow">Master Data &middot; Tabel Users &middot; Enum Role</div>
                    <div class="pg-title-row">
                        <h1 class="pg-title">Pengguna &amp; Peran</h1>
                        <span class="pg-subtitle-meta">3 peran &middot;
                            {{ number_format($activeAccountCount, 0, ',', '.') }} akun aktif</span>
                    </div>
                </div>

                <div class="pg-actions">
                    <button type="button" class="pg-btn pg-btn-outline" onclick="openAddUserModal()">
                        + Tambah pengguna
                    </button>
                </div>
            </div>

            {{-- 3 Kartu Peran --}}
            <div class="pg-role-grid">
                <div class="pg-role-card {{ $currentRole === 'admin' ? 'is-active' : '' }}">
                    <div class="pg-role-top">
                        <span class="pg-role-pill"><span class="pg-role-dot"></span> Admin</span>
                        <span class="pg-role-count">{{ $roleCounts['admin'] ?? 0 }} AKUN</span>
                    </div>
                    <p class="pg-role-desc">
                        Kelola master data (kategori &amp; aset), pengguna, verifikasi pengajuan, dan rekap laporan.
                    </p>
                </div>

                <div class="pg-role-card {{ $currentRole === 'petugas' ? 'is-active' : '' }}">
                    <div class="pg-role-top">
                        <span class="pg-role-pill"><span class="pg-role-dot"></span> Petugas</span>
                        <span class="pg-role-count">{{ $roleCounts['petugas'] ?? 0 }} AKUN</span>
                    </div>
                    <p class="pg-role-desc">
                        Verifikasi pengajuan, scan keluar/masuk, catat kondisi kembali, dan kelola denda.
                    </p>
                </div>

                <div class="pg-role-card {{ $currentRole === 'peminjam' ? 'is-active' : '' }}">
                    <div class="pg-role-top">
                        <span class="pg-role-pill"><span class="pg-role-dot"></span> Peminjam</span>
                        <span class="pg-role-count">{{ $roleCounts['peminjam'] ?? 0 }} AKUN</span>
                    </div>
                    <p class="pg-role-desc">
                        Mahasiswa (NIM) &amp; dosen/staf &mdash; ajukan pinjaman, pantau status, dan lihat denda sendiri.
                    </p>
                </div>
            </div>

            {{-- Bar Filter & Tabel Pengguna --}}
            <div class="pg-table-card">
                <form method="GET" action="{{ url()->current() }}" class="pg-filter-bar">
                    <div class="pg-filter-left">
                        <div class="pg-search-wrap">
                            <input type="text" name="q" value="{{ $searchQuery }}" class="pg-search-input"
                                placeholder="nama, email, NIM/NIP...">
                        </div>

                        <select name="role" class="pg-select" onchange="this.form.submit()">
                            <option value="semua" {{ $currentRole === 'semua' ? 'selected' : '' }}>Semua peran</option>
                            <option value="admin" {{ $currentRole === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="petugas" {{ $currentRole === 'petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="peminjam" {{ $currentRole === 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                        </select>

                        <select name="status" class="pg-select" onchange="this.form.submit()">
                            <option value="semua" {{ $currentStatus === 'semua' ? 'selected' : '' }}>Status: semua</option>
                            <option value="aktif" {{ $currentStatus === 'aktif' ? 'selected' : '' }}>Status: aktif</option>
                            <option value="nonaktif" {{ $currentStatus === 'nonaktif' ? 'selected' : '' }}>Status: nonaktif
                            </option>
                        </select>

                        <button type="submit" class="pg-btn pg-btn-outline" style="height:36px;">Filter</button>
                    </div>

                    <div class="pg-filter-hint">
                        Kolom nim_nip mengikuti peran: nim untuk peminjam, nip untuk petugas/admin.
                    </div>
                </form>

                <div class="pg-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>NIM / NIP</th>
                                <th>No. HP</th>
                                <th class="pg-num-center">Pinjaman Aktif</th>
                                <th style="text-align:right;">Tunggak</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                @php
                                    $roleName = strtolower((string) ($user->role ?? 'peminjam'));
                                    $roleLabel = match ($roleName) {
                                        'admin' => 'Admin',
                                        'petugas' => 'Petugas',
                                        default => 'Peminjam',
                                    };
                                    $idLabel = $roleName === 'peminjam' ? 'NIM' : 'NIP';
                                    $nimNip = $user->nim_nip ?? $user->nim ?? $user->nip ?? '-';
                                    $noHp = $user->no_hp ?? $user->telepon ?? $user->phone ?? '-';
                                    $pinjamanAktif = (int) ($user->pinjaman_aktif_count ?? $user->active_loans_count ?? 0);
                                    $tunggakan = (float) ($user->tunggakan_total ?? $user->total_tunggakan ?? 0);
                                    $isSuspended = (($user->status ?? 'aktif') === 'nonaktif') || ((int) ($user->is_active ?? 1) === 0);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="pg-user-name">{{ $user->name }}</div>
                                        @if (!empty($user->unit_kerja ?? $user->jabatan ?? $user->prodi ?? null))
                                            <div class="pg-user-sub">
                                                {{ $user->unit_kerja ?? $user->jabatan ?? $user->prodi }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="pg-badge-role">
                                            <span class="pg-role-dot"></span>
                                            {{ $roleLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="pg-id-type">{{ $idLabel }}</div>
                                        <div class="pg-id-num">{{ $nimNip }}</div>
                                    </td>
                                    <td>{{ $noHp }}</td>
                                    <td class="pg-num-center">{{ $pinjamanAktif }}</td>
                                    <td style="text-align:right;">
                                        @if ($tunggakan > 0)
                                            <div class="pg-debt-amount">
                                                <div>Rp</div>
                                                <div>{{ number_format($tunggakan, 0, ',', '.') }}</div>
                                            </div>
                                        @else
                                            <span class="pg-debt-none">-</span>
                                        @endif
                                    </td>
                                    <td class="pg-action-cell">
                                        <div style="display:inline-flex; gap:6px; align-items:center;">
                                            <button type="button" class="pg-btn-sm pg-btn-edit" data-id="{{ $user->id }}"
                                                data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                                data-role="{{ $roleName }}" data-nim-nip="{{ $nimNip !== '-' ? $nimNip : '' }}"
                                                data-no-hp="{{ $noHp !== '-' ? $noHp : '' }}" onclick="openEditUserModal(this)">
                                                Ubah
                                            </button>

                                            @if (Route::has('admin.pengguna.toggle-status'))
                                                <form action="{{ route('admin.pengguna.toggle-status', $user->id) }}" method="POST"
                                                    style="display:inline; margin:0;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="pg-btn-sm {{ $isSuspended ? 'pg-btn-activate' : 'pg-btn-suspend' }}">
                                                        {{ $isSuspended ? 'Aktifkan' : 'Suspend' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align:center; padding:24px; color:var(--text-muted);">
                                        Belum ada data pengguna yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Ubah Pengguna --}}
    <div id="pgUserModal" class="pg-modal-backdrop" onclick="if(event.target===this) closeUserModal()">
        <div class="pg-modal">
            <h3 id="pgModalTitle" class="pg-modal-title">Tambah Pengguna</h3>
            <form id="pgUserForm" method="POST"
                action="{{ Route::has('admin.pengguna.store') ? route('admin.pengguna.store') : '#' }}">
                @csrf
                <input type="hidden" name="_method" id="pgFormMethod" value="POST">

                <div class="pg-form-group">
                    <label class="pg-form-label" for="pgName">Nama Lengkap</label>
                    <input type="text" name="name" id="pgName" class="pg-form-control" required>
                </div>

                <div class="pg-form-group">
                    <label class="pg-form-label" for="pgEmail">Email</label>
                    <input type="email" name="email" id="pgEmail" class="pg-form-control" required>
                </div>

                <div class="pg-form-group">
                    <label class="pg-form-label" for="pgRole">Peran</label>
                    <select name="role" id="pgRole" class="pg-form-control" required>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                        <option value="peminjam">Peminjam</option>
                    </select>
                </div>

                <div class="pg-form-group">
                    <label class="pg-form-label" for="pgNimNip">NIM / NIP</label>
                    <input type="text" name="nim_nip" id="pgNimNip" class="pg-form-control">
                </div>

                <div class="pg-form-group">
                    <label class="pg-form-label" for="pgNoHp">No. HP</label>
                    <input type="text" name="no_hp" id="pgNoHp" class="pg-form-control">
                </div>

                <div class="pg-form-group" id="pgPasswordGroup">
                    <label class="pg-form-label" for="pgPassword">Password</label>
                    <input type="password" name="password" id="pgPassword" class="pg-form-control">
                </div>

                <div class="pg-modal-footer">
                    <button type="button" class="pg-btn pg-btn-outline" onclick="closeUserModal()">Batal</button>
                    <button type="submit" class="pg-btn pg-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddUserModal() {
            document.getElementById('pgModalTitle').textContent = 'Tambah Pengguna';
            document.getElementById('pgFormMethod').value = 'POST';
            document.getElementById('pgUserForm').action = "{{ Route::has('admin.pengguna.store') ? route('admin.pengguna.store') : '#' }}";
            document.getElementById('pgName').value = '';
            document.getElementById('pgEmail').value = '';
            document.getElementById('pgRole').value = 'peminjam';
            document.getElementById('pgNimNip').value = '';
            document.getElementById('pgNoHp').value = '';
            document.getElementById('pgPassword').required = true;
            document.getElementById('pgPasswordGroup').style.display = 'block';
            document.getElementById('pgUserModal').classList.add('is-open');
        }

        function openEditUserModal(btn) {
            const id = btn.getAttribute('data-id');
            document.getElementById('pgModalTitle').textContent = 'Ubah Pengguna';
            document.getElementById('pgFormMethod').value = 'PUT';
            document.getElementById('pgUserForm').action = "{{ url('/admin/pengguna') }}/" + id;
            document.getElementById('pgName').value = btn.getAttribute('data-name') || '';
            document.getElementById('pgEmail').value = btn.getAttribute('data-email') || '';
            document.getElementById('pgRole').value = btn.getAttribute('data-role') || 'peminjam';
            document.getElementById('pgNimNip').value = btn.getAttribute('data-nim-nip') || '';
            document.getElementById('pgNoHp').value = btn.getAttribute('data-no-hp') || '';
            document.getElementById('pgPassword').value = '';
            document.getElementById('pgPassword').required = false;
            document.getElementById('pgPasswordGroup').style.display = 'none';
            document.getElementById('pgUserModal').classList.add('is-open');
        }

        function closeUserModal() {
            document.getElementById('pgUserModal').classList.remove('is-open');
        }
    </script>
@endsection