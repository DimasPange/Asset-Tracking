{{--
resources/views/admin/pengajuan/index.blade.php
Halaman "Pengajuan & Verifikasi" (Admin / Petugas) — HANYA konten utama.
--}}
@extends('layouts.app')

@section('content')
    @php
        $allLoans = $loans ?? collect();
        $selectedLoan = $selectedLoan
            ?? $allLoans->firstWhere('id', (int) request('loan_id'))
            ?? $allLoans->first();

        $countDiajukan = $allLoans->where('status', 'diajukan')->count();
        $countDisetujui = $allLoans->where('status', 'disetujui')->count();
        $countDipinjam = $allLoans->where('status', 'dipinjam')->count();
        $countDikembalikan = $allLoans->where('status', 'dikembalikan')->count();
    @endphp

    <section id="verifPage" data-testid="verif-page">
        <div class="vf-head">
            <div>
                <p class="vf-eyebrow">ALUR PEMINJAMAN <span>&middot;</span> STATUS LOANS</p>
                <h1 class="vf-title">
                    Pengajuan &amp; Verifikasi
                    <small>{{ $countDiajukan }} menunggu</small>
                </h1>
            </div>

            <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="vf-filter">
                @if ($selectedLoan)
                    <input type="hidden" name="loan_id" value="{{ $selectedLoan->id }}">
                @endif
                <select name="status" onchange="this.form.submit()" aria-label="Filter status">
                    <option value="">Semua status</option>
                    <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan
                    </option>
                </select>
            </form>
        </div>

        @if (session('success'))
            <div class="vf-alert vf-alert-ok" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="vf-alert" role="alert">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Baris Atas: State Machine & Antrian Singkat --}}
        <div class="vf-top-grid">
            <div class="vf-card">
                <div class="vf-card-head">
                    <h2>Alur status peminjaman</h2>
                    <span class="vf-muted">Total {{ $allLoans->count() }} pengajuan</span>
                </div>

                <div class="vf-card-body">
                    <div class="vf-steps">
                        <div class="vf-step {{ ($selectedLoan->status ?? '') === 'diajukan' ? 'is-active' : '' }}">
                            <span class="vf-dot"></span>
                            <strong>Diajukan</strong>
                            <small>Menunggu verifikasi</small>
                        </div>
                        <div class="vf-step {{ ($selectedLoan->status ?? '') === 'disetujui' ? 'is-active' : '' }}">
                            <span class="vf-dot"></span>
                            <strong>Disetujui</strong>
                            <small>Siap diserahkan</small>
                        </div>
                        <div class="vf-step {{ ($selectedLoan->status ?? '') === 'dipinjam' ? 'is-active' : '' }}">
                            <span class="vf-dot"></span>
                            <strong>Dipinjam</strong>
                            <small>Sedang digunakan</small>
                        </div>
                        <div class="vf-step {{ ($selectedLoan->status ?? '') === 'dikembalikan' ? 'is-active' : '' }}">
                            <span class="vf-dot"></span>
                            <strong>Dikembalikan</strong>
                            <small>Selesai &amp; cek kondisi</small>
                        </div>
                    </div>

                    <div class="vf-stats">
                        <div class="vf-stat">
                            <span>DIAJUKAN</span>
                            <strong class="c-amber">{{ $countDiajukan }}</strong>
                            <small>perlu tindakan</small>
                        </div>
                        <div class="vf-stat">
                            <span>DISETUJUI</span>
                            <strong class="c-teal">{{ $countDisetujui }}</strong>
                            <small>menunggu ambil</small>
                        </div>
                        <div class="vf-stat">
                            <span>DIPINJAM</span>
                            <strong class="c-navy">{{ $countDipinjam }}</strong>
                            <small>aset aktif keluar</small>
                        </div>
                        <div class="vf-stat">
                            <span>DIKEMBALIKAN</span>
                            <strong class="c-muted">{{ $countDikembalikan }}</strong>
                            <small>sudah kembali</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="vf-card">
                <div class="vf-card-head">
                    <h2>Antrian pengajuan</h2>
                    <span class="vf-muted">Klik untuk pilih</span>
                </div>

                <div class="vf-card-body vf-queue">
                    @forelse ($allLoans as $loan)
                        @php
                            $isSelected = $selectedLoan && (int) $selectedLoan->id === (int) $loan->id;
                            $firstItem = $loan->items->first();
                            $itemSummary = $firstItem && $firstItem->asset
                                ? $firstItem->asset->nama_barang . ($loan->items->count() > 1 ? ' +' . ($loan->items->count() - 1) : '')
                                : 'Tanpa item';
                          @endphp
                        <a href="{{ route('admin.pengajuan.index', ['loan_id' => $loan->id, 'status' => request('status')]) }}"
                            class="vf-q-item {{ $isSelected ? 'is-selected' : '' }}">
                            <span class="vf-q-dot st-{{ $loan->status }}"></span>
                            <div class="vf-q-meta">
                                <strong>{{ $loan->kode_pinjam }}</strong>
                                <small>{{ $loan->user->name ?? 'Peminjam #' . $loan->user_id }} &middot;
                                    {{ $itemSummary }}</small>
                            </div>
                            <span class="vf-q-tag">{{ $loan->status }}</span>
                        </a>
                    @empty
                        <div class="vf-empty">Belum ada data pengajuan peminjaman.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Baris Bawah: Detail Pengajuan & Ubah Status --}}
        @if ($selectedLoan)
            <div class="vf-bottom-grid">
                <div class="vf-card">
                    <div class="vf-card-head">
                        <h2>Detail pengajuan</h2>
                        <code class="vf-code">{{ $selectedLoan->kode_pinjam }}</code>
                    </div>

                    <div class="vf-card-body vf-detail">
                        <div class="vf-row-2">
                            <div>
                                <label>PEMINJAM</label>
                                <strong>{{ $selectedLoan->user->name ?? 'User #' . $selectedLoan->user_id }}</strong>
                                <small>{{ $selectedLoan->user->email ?? '-' }}</small>
                            </div>
                            <div>
                                <label>TANGGAL</label>
                                <strong>Ajukan:
                                    {{ optional($selectedLoan->tanggal_pengajuan)->format('d M Y') ?? $selectedLoan->tanggal_pengajuan }}</strong>
                                <small>
                                    Pinjam: {{ $selectedLoan->tanggal_pinjam ?? '-' }} &middot;
                                    Tempo: {{ $selectedLoan->tanggal_jatuh_tempo ?? '-' }}
                                </small>
                            </div>
                        </div>

                        <div>
                            <label>KEPERLUAN</label>
                            <p class="vf-keperluan">{{ $selectedLoan->keperluan }}</p>
                        </div>

                        <div>
                            <label>DAFTAR ASET ({{ $selectedLoan->items->count() }} ITEM)</label>
                            <div class="vf-items">
                                @forelse ($selectedLoan->items as $item)
                                    <div class="vf-item-row">
                                        <div>
                                            <strong>{{ $item->asset->nama_barang ?? 'Aset #' . $item->asset_id }}</strong>
                                            <small>{{ $item->asset->kode_barang ?? '-' }} &middot; Status aset:
                                                {{ $item->asset->status ?? '-' }}</small>
                                        </div>
                                        <span class="vf-item-cond">
                                            Kembali: {{ $item->kondisi_kembali ?? '-' }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="vf-empty">Tidak ada item pada pengajuan ini.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="vf-card">
                    <div class="vf-card-head">
                        <h2>Atur status pengajuan</h2>
                        <span class="vf-pill st-{{ $selectedLoan->status }}">{{ $selectedLoan->status }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.pengajuan.status', $selectedLoan->id) }}"
                        class="vf-card-body vf-form">
                        @csrf
                        @method('PATCH')

                        <div class="vf-field">
                            <label for="vfStatus">Status baru</label>
                            <select id="vfStatus" name="status" required>
                                <option value="diajukan" {{ $selectedLoan->status === 'diajukan' ? 'selected' : '' }}>Diajukan
                                </option>
                                <option value="disetujui" {{ $selectedLoan->status === 'disetujui' ? 'selected' : '' }}>Disetujui
                                </option>
                                <option value="dipinjam" {{ $selectedLoan->status === 'dipinjam' ? 'selected' : '' }}>Dipinjam
                                </option>
                                <option value="dikembalikan" {{ $selectedLoan->status === 'dikembalikan' ? 'selected' : '' }}>
                                    Dikembalikan</option>
                                <option value="ditolak" {{ $selectedLoan->status === 'ditolak' ? 'selected' : '' }}>Ditolak
                                </option>
                            </select>
                        </div>

                        @if ($selectedLoan->items->isNotEmpty())
                            <div class="vf-field">
                                <label>Kondisi kembali (jika status Dikembalikan)</label>
                                <div class="vf-cond-list">
                                    @foreach ($selectedLoan->items as $item)
                                        <div class="vf-cond-row">
                                            <span>{{ $item->asset->kode_barang ?? 'Item #' . $item->id }}</span>
                                            <select name="kondisi_kembali[{{ $item->id }}]">
                                                <option value="">-- Pilih --</option>
                                                <option value="baik" {{ ($item->kondisi_kembali ?? '') === 'baik' ? 'selected' : '' }}>
                                                    Baik</option>
                                                <option value="rusak_ringan" {{ ($item->kondisi_kembali ?? '') === 'rusak_ringan' ? 'selected' : '' }}>Rusak ringan</option>
                                                <option value="rusak_berat" {{ ($item->kondisi_kembali ?? '') === 'rusak_berat' ? 'selected' : '' }}>Rusak berat</option>
                                            </select>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="vf-info-box">
                            <span>Diverifikasi oleh:
                                <strong>{{ $selectedLoan->approver->name ?? (auth()->user()->name ?? 'Admin') }}</strong></span>
                            @if ($selectedLoan->tanggal_kembali)
                                <span>Tanggal kembali: <strong>{{ $selectedLoan->tanggal_kembali }}</strong></span>
                            @endif
                        </div>

                        <button type="submit" class="vf-btn vf-btn-primary vf-full">Simpan Status</button>
                    </form>
                </div>
            </div>
        @endif
    </section>

    <style>
        #verifPage {
            --line: #dce4e7;
            --line-soft: #edf1f2;
            --card: #ffffff;
            --ink: #172938;
            --muted: #6e7f87;
            --teal: #0a8878;
            --teal-dark: #077062;
            --teal-bg: #eaf8f1;
            --navy: #0d2238;
            --amber: #b86b00;
            --amber-bg: #fff6e6;
            --red: #bd3e32;
            --red-bg: #fff5f4;
            padding: 22px 26px;
            color: var(--ink);
        }

        #verifPage,
        #verifPage *,
        #verifPage *::before,
        #verifPage *::after {
            box-sizing: border-box;
        }

        #verifPage a {
            color: inherit;
            text-decoration: none;
        }

        #verifPage button,
        #verifPage select {
            font: inherit;
        }

        .vf-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .vf-eyebrow {
            margin: 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 10px;
            letter-spacing: 0.12em;
            color: var(--muted);
            text-transform: uppercase;
        }

        .vf-title {
            margin: 4px 0 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            display: flex;
            align-items: baseline;
            gap: 10px;
            flex-wrap: wrap;
        }

        .vf-title small {
            font-size: 12px;
            font-weight: 600;
            color: var(--teal-dark);
        }

        .vf-muted {
            font-size: 11px;
            color: var(--muted);
        }

        .vf-filter select,
        .vf-form select {
            min-height: 36px;
            padding: 0 10px;
            border-radius: 7px;
            border: 1px solid #cfd9dd;
            background: var(--card);
            color: var(--ink);
            font-size: 12px;
        }

        .vf-alert {
            margin-bottom: 14px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #f0c3bf;
            background: var(--red-bg);
            color: var(--red);
            font-size: 12px;
        }

        .vf-alert-ok {
            border-color: #bde3d3;
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .vf-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .vf-top-grid,
        .vf-bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(290px, 1fr);
            gap: 16px;
            align-items: start;
        }

        .vf-bottom-grid {
            margin-top: 16px;
        }

        .vf-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(21, 57, 70, 0.03);
        }

        .vf-card-head {
            min-height: 48px;
            padding: 0 16px;
            border-bottom: 1px solid var(--line-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .vf-card-head h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .vf-code {
            padding: 3px 8px;
            border-radius: 5px;
            border: 1px solid var(--line);
            background: #f8fafb;
            font-size: 11px;
            font-weight: 700;
        }

        .vf-card-body {
            padding: 16px;
        }

        .vf-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 14px;
        }

        .vf-step {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--line-soft);
            background: #fafcfc;
        }

        .vf-step.is-active {
            border-color: var(--teal);
            background: var(--teal-bg);
        }

        .vf-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #b7c5cb;
            margin-bottom: 6px;
        }

        .vf-step.is-active .vf-dot {
            background: var(--teal);
        }

        .vf-step strong {
            display: block;
            font-size: 12px;
        }

        .vf-step small {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-top: 2px;
        }

        .vf-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .vf-stat {
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid var(--line-soft);
            background: #f9fbfb;
        }

        .vf-stat span {
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: var(--muted);
        }

        .vf-stat strong {
            display: block;
            font-size: 20px;
            font-weight: 800;
            margin: 2px 0;
        }

        .vf-stat small {
            display: block;
            font-size: 10px;
            color: var(--muted);
        }

        .c-amber {
            color: var(--amber);
        }

        .c-teal {
            color: var(--teal-dark);
        }

        .c-navy {
            color: var(--navy);
        }

        .c-muted {
            color: var(--muted);
        }

        .vf-queue {
            display: grid;
            gap: 8px;
            max-height: 250px;
            overflow: auto;
        }

        .vf-q-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            border: 1px solid var(--line-soft);
            background: #ffffff;
        }

        .vf-q-item:hover,
        .vf-q-item.is-selected {
            border-color: var(--teal);
            background: var(--teal-bg);
        }

        .vf-q-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--amber);
            flex-shrink: 0;
        }

        .vf-q-dot.st-disetujui,
        .vf-q-dot.st-dipinjam {
            background: var(--teal);
        }

        .vf-q-dot.st-dikembalikan {
            background: #8da0a8;
        }

        .vf-q-dot.st-ditolak {
            background: var(--red);
        }

        .vf-q-meta {
            flex: 1;
            min-width: 0;
        }

        .vf-q-meta strong {
            display: block;
            font-size: 12px;
        }

        .vf-q-meta small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .vf-q-tag {
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
            padding: 2px 7px;
            border-radius: 99px;
            background: #f1f5f6;
            color: var(--ink);
        }

        .vf-detail {
            display: grid;
            gap: 14px;
        }

        .vf-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .vf-detail label,
        .vf-form label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .vf-detail strong {
            display: block;
            font-size: 13px;
        }

        .vf-detail small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-top: 2px;
        }

        .vf-keperluan {
            margin: 0;
            padding: 10px 12px;
            border-radius: 7px;
            background: #f8fafb;
            border: 1px solid var(--line-soft);
            font-size: 12px;
            line-height: 1.5;
        }

        .vf-items {
            display: grid;
            gap: 8px;
        }

        .vf-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 7px;
            border: 1px solid var(--line-soft);
        }

        .vf-item-row strong {
            font-size: 12px;
        }

        .vf-item-row small {
            font-size: 11px;
        }

        .vf-item-cond {
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
        }

        .vf-form {
            display: grid;
            gap: 14px;
        }

        .vf-form select {
            width: 100%;
        }

        .vf-cond-list {
            display: grid;
            gap: 8px;
        }

        .vf-cond-row {
            display: grid;
            grid-template-columns: 1fr 140px;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
        }

        .vf-info-box {
            display: grid;
            gap: 4px;
            padding: 10px 12px;
            border-radius: 7px;
            background: #f8fafb;
            border: 1px solid var(--line-soft);
            font-size: 11px;
            color: var(--muted);
        }

        .vf-pill {
            padding: 3px 9px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            background: var(--amber-bg);
            color: var(--amber);
        }

        .vf-pill.st-disetujui,
        .vf-pill.st-dipinjam {
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .vf-pill.st-dikembalikan {
            background: #eef2f4;
            color: var(--muted);
        }

        .vf-pill.st-ditolak {
            background: var(--red-bg);
            color: var(--red);
        }

        .vf-btn {
            min-height: 38px;
            padding: 0 14px;
            border-radius: 7px;
            border: 0;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .vf-btn-primary {
            background: var(--teal);
            color: #ffffff;
        }

        .vf-btn-primary:hover {
            background: var(--teal-dark);
        }

        .vf-full {
            width: 100%;
        }

        .vf-empty {
            padding: 14px;
            text-align: center;
            font-size: 12px;
            color: var(--muted);
        }

        @media (max-width: 960px) {

            .vf-top-grid,
            .vf-bottom-grid,
            .vf-steps,
            .vf-stats,
            .vf-row-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection