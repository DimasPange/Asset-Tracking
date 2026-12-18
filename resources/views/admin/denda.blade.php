{{--
resources/views/admin/denda.blade.php
Halaman "Denda & Tarif" (Admin / Petugas) — HANYA konten utama.
--}}
@extends('layouts.app')

@section('content')
    @php
        $allFines = $fines ?? collect();
        $currentStatus = request('status', 'belum_bayar');
        $currentSort = request('sort', 'tertinggi');

        $unpaidFines = $allFines->where('status_bayar', 'belum_bayar');
        $paidFines = $allFines->where('status_bayar', 'lunas');

        $totalBelumLunas = $unpaidFines->sum(fn($f) => (float) ($f->total_denda ?? 0));
        $totalTertagih = $paidFines->sum(fn($f) => (float) ($f->total_denda ?? 0));
        $rataTelat = $allFines->count() > 0
            ? number_format((float) $allFines->avg(fn($f) => (int) ($f->jumlah_hari_terlambat ?? 0)), 1, ',', '.')
            : '0,0';
        $terhambatCount = $unpaidFines->pluck('loan_id')->filter()->unique()->count();

        $filteredFines = $allFines->when(in_array($currentStatus, ['belum_bayar', 'lunas'], true), function ($col) use ($currentStatus) {
            return $col->where('status_bayar', $currentStatus);
        });

        $filteredFines = $currentSort === 'terbaru'
            ? $filteredFines->sortByDesc('id')
            : $filteredFines->sortByDesc(fn($f) => (float) ($f->total_denda ?? 0));
    @endphp

    <section id="dendaPage" data-testid="denda-page">
        <div class="dn-head">
            <div>
                <p class="dn-eyebrow">TAGIHAN <span>&middot;</span> TABEL FINES</p>
                <h1 class="dn-title">Denda &amp; Tarif</h1>
            </div>

            <div class="dn-head-actions">
                <a href="{{ route('admin.pengajuan.index') }}" class="dn-btn dn-btn-outline">Kembali ke Pengajuan</a>
                <button type="button" class="dn-btn dn-btn-primary" onclick="window.print()">Cetak / Rekap</button>
            </div>
        </div>

        @if (session('success'))
            <div class="dn-alert dn-alert-ok" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="dn-alert" role="alert">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="dn-kpis">
            <div class="dn-kpi">
                <span>BELUM BAYAR</span>
                <strong class="c-red">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</strong>
                <small>{{ $unpaidFines->count() }} tagihan belum bayar</small>
            </div>

            <div class="dn-kpi">
                <span>LUNAS</span>
                <strong class="c-teal">Rp {{ number_format($totalTertagih, 0, ',', '.') }}</strong>
                <small>{{ $paidFines->count() }} tagihan lunas</small>
            </div>

            <div class="dn-kpi">
                <span>RATA-RATA KETERLAMBATAN</span>
                <strong class="c-ink">{{ $rataTelat }}</strong>
                <small>hari per catatan denda</small>
            </div>

            <div class="dn-kpi">
                <span>TERHAMBAT KARENA DENDA</span>
                <strong class="c-ink">{{ $terhambatCount }}</strong>
                <small>pinjaman belum bayar</small>
            </div>
        </div>

        <div class="dn-grid">
            <div class="dn-card">
                <div class="dn-toolbar">
                    <div class="dn-tabs">
                        <a href="{{ route('admin.denda.index', ['status' => 'belum_bayar', 'sort' => $currentSort]) }}"
                            class="dn-tab {{ $currentStatus === 'belum_bayar' ? 'is-active' : '' }}">
                            Belum bayar <b>{{ $unpaidFines->count() }}</b>
                        </a>
                        <a href="{{ route('admin.denda.index', ['status' => 'lunas', 'sort' => $currentSort]) }}"
                            class="dn-tab {{ $currentStatus === 'lunas' ? 'is-active' : '' }}">
                            Lunas <b>{{ $paidFines->count() }}</b>
                        </a>
                        <a href="{{ route('admin.denda.index', ['status' => 'all', 'sort' => $currentSort]) }}"
                            class="dn-tab {{ $currentStatus === 'all' ? 'is-active' : '' }}">
                            Semua <b>{{ $allFines->count() }}</b>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.denda.index') }}" class="dn-sort">
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                        <select name="sort" onchange="this.form.submit()" aria-label="Urutkan denda">
                            <option value="tertinggi" {{ $currentSort === 'tertinggi' ? 'selected' : '' }}>Sortir: tertinggi
                            </option>
                            <option value="terbaru" {{ $currentSort === 'terbaru' ? 'selected' : '' }}>Sortir: terbaru
                            </option>
                        </select>
                    </form>
                </div>

                <div class="dn-table-wrap">
                    <table class="dn-table">
                        <thead>
                            <tr>
                                <th>ID DENDA</th>
                                <th>PINJAMAN</th>
                                <th>TARIF/HARI</th>
                                <th>TOTAL DENDA</th>
                                <th>STATUS BAYAR</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($fines as $fine)
                                @php
                                    $itemRusak = $fine->loan?->items
                                        ? $fine->loan->items->filter(fn($it) => in_array($it->kondisi_kembali, ['rusak_ringan', 'rusak_berat'], true))
                                        : collect();
                                @endphp
                                <tr>
                                    <td>#{{ $fine->id }}</td>
                                    <td>
                                        <strong>{{ $fine->loan?->kode_pinjam ?? '-' }}</strong>
                                        <div><small>{{ $fine->loan?->user?->name ?? '-' }}</small></div>
                                    </td>
                                    <td>
                                        <div>Telat: {{ $fine->jumlah_hari_terlambat }} hari (Rp
                                            {{ number_format($fine->tarif_per_hari, 0, ',', '.') }}/hari)
                                        </div>
                                        @if ($itemRusak->isNotEmpty())
                                            <div>
                                                <small style="color: #b91c1c; font-weight: 600;">
                                                    Rusak:
                                                    @foreach ($itemRusak as $ir)
                                                        {{ $ir->asset?->nama_barang ?? 'Item #' . $ir->id }}
                                                        ({{ $ir->kondisi_kembali }}){{ !$loop->last ? ', ' : '' }}
                                                    @endforeach
                                                </small>
                                            </div>
                                        @endif
                                    </td>
                                    <td><strong>Rp {{ number_format($fine->total_denda, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <span class="dn-badge {{ $fine->status_bayar === 'lunas' ? 'is-paid' : 'is-unpaid' }}">
                                            {{ $fine->status_bayar === 'lunas' ? 'Lunas' : 'Belum Bayar' }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.denda.update', $fine->id) }}" method="POST"
                                            class="dn-action-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status_bayar" class="dn-select"
                                                aria-label="Status pembayaran denda #{{ $fine->id }}">
                                                <option value="belum_bayar" {{ $fine->status_bayar === 'belum_bayar' ? 'selected' : '' }}>
                                                    Belum Bayar
                                                </option>
                                                <option value="lunas" {{ $fine->status_bayar === 'lunas' ? 'selected' : '' }}>
                                                    Lunas
                                                </option>
                                            </select>
                                            <button type="submit" class="dn-btn-save">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                <span>Simpan</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Belum ada data denda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="dn-card dn-rules">
                <div class="dn-card-head">
                    <h2>Aturan perhitungan</h2>
                    <span class="dn-muted">Tabel fines</span>
                </div>

                <div class="dn-card-body">
                    <pre class="dn-formula">total_denda = jumlah_hari_terlambat &times; tarif_per_hari</pre>

                    <ul class="dn-rule-list">
                        <li>
                            <span class="b-dot b-teal"></span>
                            <div><strong>jumlah_hari_terlambat</strong> dihitung dari selisih hari melewati jatuh tempo
                                pengembalian.</div>
                        </li>
                        <li>
                            <span class="b-dot b-amber"></span>
                            <div><strong>tarif_per_hari</strong> disimpan dalam format desimal dan dikalikan otomatis ke
                                <strong>total_denda</strong>.
                            </div>
                        </li>
                        <li>
                            <span class="b-dot b-red"></span>
                            <div><strong>status_bayar</strong> bernilai <code>belum_bayar</code> atau <code>lunas</code>.
                            </div>
                        </li>
                    </ul>

                    <div class="dn-rule-note">
                        Setiap baris denda terhubung ke <code>loan_id</code> pada tabel <code>fines</code>.
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <style>
        #dendaPage {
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

        #dendaPage,
        #dendaPage *,
        #dendaPage *::before,
        #dendaPage *::after {
            box-sizing: border-box;
        }

        #dendaPage a {
            color: inherit;
            text-decoration: none;
        }

        #dendaPage button,
        #dendaPage select {
            font: inherit;
        }

        .dn-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .dn-eyebrow {
            margin: 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 10px;
            letter-spacing: 0.12em;
            color: var(--muted);
            text-transform: uppercase;
        }

        .dn-title {
            margin: 4px 0 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .dn-head-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dn-btn {
            min-height: 36px;
            padding: 0 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .dn-btn-outline {
            background: var(--card);
            border: 1px solid #cfd9dd;
            color: var(--ink);
        }

        .dn-btn-primary {
            background: var(--teal);
            border: 1px solid var(--teal);
            color: #ffffff;
        }

        .dn-btn-primary:hover {
            background: var(--teal-dark);
        }

        .dn-alert {
            margin-bottom: 14px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #f0c3bf;
            background: var(--red-bg);
            color: var(--red);
            font-size: 12px;
        }

        .dn-alert-ok {
            border-color: #bde3d3;
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .dn-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .dn-kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .dn-kpi {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 14px 16px;
            box-shadow: 0 2px 8px rgba(21, 57, 70, 0.03);
        }

        .dn-kpi span {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .dn-kpi strong {
            display: block;
            font-size: 24px;
            font-weight: 800;
            margin: 6px 0 4px;
            letter-spacing: -0.02em;
        }

        .dn-kpi small {
            display: block;
            font-size: 11px;
            color: var(--muted);
        }

        .c-red {
            color: var(--red);
        }

        .c-teal {
            color: var(--teal-dark);
        }

        .c-ink {
            color: var(--ink);
        }

        .dn-muted {
            font-size: 11px;
            color: var(--muted);
        }

        .dn-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(280px, 1fr);
            gap: 16px;
            align-items: start;
        }

        .dn-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(21, 57, 70, 0.03);
        }

        .dn-action-form {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .dn-select {
            height: 34px;
            padding: 0 10px;
            font-size: 13px;
            font-weight: 500;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .dn-select:hover {
            border-color: #94a3b8;
        }

        .dn-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .dn-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 34px;
            padding: 0 13px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
            border: 1px solid #1d4ed8;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
            transition: transform 0.12s ease, background 0.15s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }

        .dn-btn-save:hover {
            background: linear-gradient(180deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 3px 8px rgba(29, 78, 216, 0.25);
        }

        .dn-btn-save:active {
            transform: translateY(1px);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
        }

        .dn-card-head {
            min-height: 48px;
            padding: 0 16px;
            border-bottom: 1px solid var(--line-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .dn-card-head h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .dn-card-body {
            padding: 16px;
        }

        .dn-toolbar {
            padding: 12px 16px;
            border-bottom: 1px solid var(--line-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dn-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .dn-tab {
            min-height: 32px;
            padding: 0 11px;
            border-radius: 7px;
            border: 1px solid var(--line);
            background: #f9fbfb;
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .dn-tab.is-active {
            background: var(--navy);
            border-color: var(--navy);
            color: #ffffff;
        }

        .dn-tab b {
            font-weight: 800;
        }

        .dn-sort select {
            min-height: 32px;
            padding: 0 10px;
            border-radius: 7px;
            border: 1px solid #cfd9dd;
            background: var(--card);
            color: var(--ink);
            font-size: 11px;
        }

        .dn-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .dn-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .dn-table th {
            text-align: left;
            padding: 10px 12px;
            font-size: 10px;
            letter-spacing: 0.06em;
            color: var(--muted);
            border-bottom: 1px solid var(--line-soft);
            background: #fafcfc;
            white-space: nowrap;
        }

        .dn-table td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--line-soft);
            vertical-align: top;
        }

        .dn-table td strong {
            display: block;
            font-size: 12px;
        }

        .dn-table td small {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-top: 2px;
        }

        .dn-code,
        .dn-loan-badge {
            padding: 3px 7px;
            border-radius: 5px;
            border: 1px solid var(--line);
            background: #f8fafb;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .dn-total {
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .dn-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 8px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
            background: var(--red-bg);
            color: var(--red);
        }

        .dn-badge i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            display: block;
        }

        .dn-badge.st-lunas {
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .dn-inline-form {
            display: inline;
        }

        .dn-btn-sm {
            min-height: 28px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1px solid #bde3d3;
            background: var(--teal-bg);
            color: var(--teal-dark);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .dn-btn-sm:hover {
            background: var(--teal);
            color: #ffffff;
            border-color: var(--teal);
        }

        .dn-empty {
            text-align: center;
            padding: 24px 12px !important;
            color: var(--muted);
        }

        .dn-formula {
            margin: 0 0 14px;
            padding: 10px 12px;
            border-radius: 7px;
            background: #f4f7f8;
            border: 1px solid var(--line-soft);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 11px;
            color: var(--ink);
            overflow-x: auto;
        }

        .dn-rule-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 12px;
        }

        .dn-rule-list li {
            display: flex;
            gap: 9px;
            font-size: 11px;
            line-height: 1.5;
            color: #3c4f58;
        }

        .b-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            margin-top: 5px;
            flex-shrink: 0;
        }

        .b-teal {
            background: var(--teal);
        }

        .b-amber {
            background: var(--amber);
        }

        .b-red {
            background: var(--red);
        }

        .dn-rule-note {
            margin-top: 14px;
            padding: 10px 12px;
            border-radius: 7px;
            background: #f9fbfb;
            border: 1px dashed #cfd9dd;
            font-size: 11px;
            line-height: 1.5;
            color: var(--muted);
        }

        @media (max-width: 1024px) {
            .dn-kpis {
                grid-template-columns: repeat(2, 1fr);
            }

            .dn-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            #dendaPage {
                padding: 16px 14px;
            }

            .dn-kpis {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection