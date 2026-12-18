{{--
resources/views/admin/pengembalian.blade.php
Halaman "Pengembalian" (Admin / Petugas) — HANYA konten utama.
--}}
@extends('layouts.app')

@section('content')
    @php
        $allLoans = $loans ?? collect();
        $activeLoans = $allLoans->where('status', 'dipinjam')->values();
        $returnedLoans = $allLoans->where('status', 'dikembalikan')->values();

        $currentTab = request('tab', 'aktif');
        $listLoans = $currentTab === 'riwayat' ? $returnedLoans : $activeLoans;

        $selectedLoan = $selectedLoan
            ?? $listLoans->firstWhere('id', (int) request('loan_id'))
            ?? $listLoans->first()
            ?? $allLoans->first();

        $lateCount = $activeLoans->filter(function ($loan) {
            if (empty($loan->tanggal_jatuh_tempo)) {
                return false;
            }
            return now()->startOfDay()->gt(\Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->startOfDay());
        })->count();

        $estimatedLateDays = 0;
        if ($selectedLoan && !empty($selectedLoan->tanggal_jatuh_tempo)) {
            $due = \Carbon\Carbon::parse($selectedLoan->tanggal_jatuh_tempo)->startOfDay();
            $today = now()->startOfDay();
            if ($today->gt($due)) {
                $estimatedLateDays = $due->diffInDays($today);
            }
        }
    @endphp

    <section id="kembaliPage" data-testid="kembali-page">
        <div class="kb-head">
            <div>
                <p class="kb-eyebrow">SIRKULASI <span>&middot;</span> LOAN &amp; LOAN__ITEMS</p>
                <h1 class="kb-title">
                    Pengembalian Aset
                    <small>{{ $activeLoans->count() }} sedang dipinjam</small>
                </h1>
            </div>

            <div class="kb-head-actions">
                <a href="{{ route('admin.pengajuan.index') }}" class="kb-btn kb-btn-outline">Pengajuan &amp; Verifikasi</a>
                @if (\Illuminate\Support\Facades\Route::has('admin.denda.index'))
                    <a href="{{ route('admin.denda.index') }}" class="kb-btn kb-btn-primary">Data Denda</a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="kb-alert kb-alert-ok" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="kb-alert" role="alert">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 4 Kartu Ringkasan --}}
        <div class="kb-kpis">
            <div class="kb-kpi">
                <span>SEDANG DIPINJAM</span>
                <strong class="c-navy">{{ $activeLoans->count() }}</strong>
                <small>menunggu pengembalian</small>
            </div>

            <div class="kb-kpi">
                <span>LEWAT JATUH TEMPO</span>
                <strong class="c-red">{{ $lateCount }}</strong>
                <small>berpotensi denda keterlambatan</small>
            </div>

            <div class="kb-kpi">
                <span>SUDAH DIKEMBALIKAN</span>
                <strong class="c-teal">{{ $returnedLoans->count() }}</strong>
                <small>status loans dikembalikan</small>
            </div>

            <div class="kb-kpi">
                <span>TOTAL ITEM AKTIF</span>
                <strong class="c-ink">{{ $activeLoans->sum(fn($l) => $l->items->count()) }}</strong>
                <small>unit aset pada loan__items</small>
            </div>
        </div>

        {{-- Grid Atas: Daftar Pinjaman & Detail Item --}}
        <div class="kb-top-grid">
            <div class="kb-card">
                <div class="kb-toolbar">
                    <div class="kb-tabs">
                        <a href="{{ route('admin.pengembalian.index', ['tab' => 'aktif']) }}"
                            class="kb-tab {{ $currentTab === 'aktif' ? 'is-active' : '' }}">
                            Sedang dipinjam <b>{{ $activeLoans->count() }}</b>
                        </a>
                        <a href="{{ route('admin.pengembalian.index', ['tab' => 'riwayat']) }}"
                            class="kb-tab {{ $currentTab === 'riwayat' ? 'is-active' : '' }}">
                            Riwayat kembali <b>{{ $returnedLoans->count() }}</b>
                        </a>
                    </div>
                    <span class="kb-muted">Pilih transaksi</span>
                </div>

                <div class="kb-card-body kb-list">
                    @forelse ($listLoans as $loan)
                        @php
                            $isSelected = $selectedLoan && (int) $selectedLoan->id === (int) $loan->id;
                            $isOverdue = $loan->status === 'dipinjam'
                                && !empty($loan->tanggal_jatuh_tempo)
                                && now()->startOfDay()->gt(\Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->startOfDay());
                          @endphp
                        <a href="{{ route('admin.pengembalian.index', ['tab' => $currentTab, 'loan_id' => $loan->id]) }}"
                            class="kb-row {{ $isSelected ? 'is-selected' : '' }}">
                            <span
                                class="kb-dot {{ $isOverdue ? 'is-late' : ($loan->status === 'dikembalikan' ? 'is-done' : '') }}"></span>
                            <div class="kb-row-meta">
                                <strong>{{ $loan->kode_pinjam ?? ('PNJ-' . $loan->id) }}</strong>
                                <small>
                                    {{ $loan->user->name ?? 'Peminjam #' . $loan->user_id }} &middot;
                                    {{ $loan->items->count() }} item &middot;
                                    Tempo: {{ $loan->tanggal_jatuh_tempo ?? '-' }}
                                </small>
                            </div>
                            <span class="kb-tag {{ $isOverdue ? 'is-late' : '' }}">
                                {{ $isOverdue ? 'Terlambat' : $loan->status }}
                            </span>
                        </a>
                    @empty
                        <div class="kb-empty">Tidak ada data peminjaman pada tab ini.</div>
                    @endforelse
                </div>
            </div>

            {{-- Detail Pinjaman Terpilih --}}
            <div class="kb-card">
                <div class="kb-card-head">
                    <h2>Detail peminjaman</h2>
                    @if ($selectedLoan)
                        <code class="kb-code">{{ $selectedLoan->kode_pinjam ?? ('PNJ-' . $selectedLoan->id) }}</code>
                    @endif
                </div>

                <div class="kb-card-body">
                    @if ($selectedLoan)
                        <div class="kb-detail">
                            <div class="kb-row-2">
                                <div>
                                    <label>PEMINJAM</label>
                                    <strong>{{ $selectedLoan->user->name ?? 'User #' . $selectedLoan->user_id }}</strong>
                                    <small>{{ $selectedLoan->user->email ?? '-' }}</small>
                                </div>
                                <div>
                                    <label>JADWAL</label>
                                    <strong>Pinjam: {{ $selectedLoan->tanggal_pinjam ?? '-' }}</strong>
                                    <small>
                                        Tempo: {{ $selectedLoan->tanggal_jatuh_tempo ?? '-' }} &middot;
                                        Kembali: {{ $selectedLoan->tanggal_kembali ?? '-' }}
                                    </small>
                                </div>
                            </div>

                            <div>
                                <label>ITEM ASET ({{ $selectedLoan->items->count() }})</label>
                                <div class="kb-items">
                                    @forelse ($selectedLoan->items as $item)
                                        <div class="kb-item">
                                            <div>
                                                <strong>{{ $item->asset->nama_barang ?? 'Aset #' . $item->asset_id }}</strong>
                                                <small>{{ $item->asset->kode_barang ?? '-' }} &middot; Aset:
                                                    {{ $item->asset->status ?? '-' }}</small>
                                            </div>
                                            <span class="kb-item-badge">
                                                Kondisi kembali: {{ $item->kondisi_kembali ?? '-' }}
                                            </span>
                                        </div>
                                    @empty
                                        <div class="kb-empty">Tidak ada item aset.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="kb-empty">Pilih transaksi peminjaman terlebih dahulu.</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Konfirmasi Pengembalian & Denda --}}
        @if ($selectedLoan && $selectedLoan->status === 'dipinjam')
            <div class="kb-card kb-form-card">
                <div class="kb-card-head">
                    <h2>Form konfirmasi pengembalian</h2>
                    <span class="kb-muted">
                        Estimasi telat: <strong>{{ $estimatedLateDays }} hari</strong>
                    </span>
                </div>

                <form method="POST" action="{{ route('admin.pengembalian.store', $selectedLoan->id) }}"
                    class="kb-card-body kb-form">
                    @csrf

                    <div class="kb-field">
                        <label>Kondisi kembali per item (disimpan ke <code>loan__items.kondisi_kembali</code>)</label>
                        <div class="kb-cond-grid">
                            @foreach ($selectedLoan->items as $item)
                                <div class="kb-cond-box">
                                    <div>
                                        <strong>{{ $item->asset->nama_barang ?? 'Aset #' . $item->asset_id }}</strong>
                                        <small>{{ $item->asset->kode_barang ?? '-' }}</small>
                                    </div>
                                    <select name="kondisi_kembali[{{ $item->id }}]" required
                                        aria-label="Kondisi kembali {{ $item->asset->kode_barang ?? $item->id }}">
                                        <option value="baik">Baik</option>
                                        <option value="rusak_ringan">Rusak ringan</option>
                                        <option value="rusak_berat">Rusak berat</option>
                                    </select>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="kb-row-3">
                        <div class="kb-field">
                            <label for="kbHariTelat">Jumlah hari terlambat</label>
                            <input id="kbHariTelat" type="number" name="jumlah_hari_terlambat" min="0"
                                value="{{ old('jumlah_hari_terlambat', $estimatedLateDays) }}">
                        </div>

                        <div class="kb-field">
                            <label for="kbTarifHari">Tarif per hari (Rp)</label>
                            <input id="kbTarifHari" type="number" name="tarif_per_hari" min="0" step="100"
                                value="{{ old('tarif_per_hari', 0) }}">
                        </div>

                        <div class="kb-field">
                            <label for="kbStatusBayar">Status bayar denda</label>
                            <select id="kbStatusBayar" name="status_bayar">
                                <option value="belum_bayar" {{ old('status_bayar') === 'belum_bayar' ? 'selected' : '' }}>Belum
                                    bayar</option>
                                <option value="lunas" {{ old('status_bayar') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            </select>
                        </div>
                    </div>

                    <div class="kb-form-foot">
                        <small class="kb-muted">
                            Menyimpan akan mengisi <code>tanggal_kembali</code>, mengubah status pinjaman menjadi
                            <code>dikembalikan</code>, dan mengembalikan status aset menjadi <code>tersedia</code>.
                        </small>
                        <button type="submit" class="kb-btn kb-btn-primary">Konfirmasi Pengembalian</button>
                    </div>
                </form>
            </div>
        @endif
    </section>

    <style>
        #kembaliPage {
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

        #kembaliPage,
        #kembaliPage *,
        #kembaliPage *::before,
        #kembaliPage *::after {
            box-sizing: border-box;
        }

        #kembaliPage a {
            color: inherit;
            text-decoration: none;
        }

        #kembaliPage button,
        #kembaliPage select,
        #kembaliPage input {
            font: inherit;
        }

        .kb-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .kb-eyebrow {
            margin: 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 10px;
            letter-spacing: 0.12em;
            color: var(--muted);
            text-transform: uppercase;
        }

        .kb-title {
            margin: 4px 0 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            display: flex;
            align-items: baseline;
            gap: 10px;
            flex-wrap: wrap;
        }

        .kb-title small {
            font-size: 12px;
            font-weight: 600;
            color: var(--teal-dark);
        }

        .kb-head-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .kb-muted {
            font-size: 11px;
            color: var(--muted);
        }

        .kb-btn {
            min-height: 36px;
            padding: 0 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 0;
        }

        .kb-btn-outline {
            background: var(--card);
            border: 1px solid #cfd9dd;
            color: var(--ink);
        }

        .kb-btn-primary {
            background: var(--teal);
            color: #ffffff;
        }

        .kb-btn-primary:hover {
            background: var(--teal-dark);
        }

        .kb-alert {
            margin-bottom: 14px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #f0c3bf;
            background: var(--red-bg);
            color: var(--red);
            font-size: 12px;
        }

        .kb-alert-ok {
            border-color: #bde3d3;
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .kb-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .kb-kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .kb-kpi {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 14px 16px;
            box-shadow: 0 2px 8px rgba(21, 57, 70, 0.03);
        }

        .kb-kpi span {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .kb-kpi strong {
            display: block;
            font-size: 24px;
            font-weight: 800;
            margin: 6px 0 4px;
        }

        .kb-kpi small {
            display: block;
            font-size: 11px;
            color: var(--muted);
        }

        .c-navy {
            color: var(--navy);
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

        .kb-top-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1.35fr);
            gap: 16px;
            align-items: start;
        }

        .kb-form-card {
            margin-top: 16px;
        }

        .kb-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(21, 57, 70, 0.03);
        }

        .kb-card-head,
        .kb-toolbar {
            min-height: 48px;
            padding: 0 16px;
            border-bottom: 1px solid var(--line-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .kb-card-head h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .kb-card-body {
            padding: 16px;
        }

        .kb-code {
            padding: 3px 8px;
            border-radius: 5px;
            border: 1px solid var(--line);
            background: #f8fafb;
            font-size: 11px;
            font-weight: 700;
        }

        .kb-tabs {
            display: flex;
            gap: 6px;
        }

        .kb-tab {
            min-height: 30px;
            padding: 0 10px;
            border-radius: 7px;
            border: 1px solid var(--line);
            background: #f9fbfb;
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .kb-tab.is-active {
            background: var(--navy);
            border-color: var(--navy);
            color: #ffffff;
        }

        .kb-list {
            display: grid;
            gap: 8px;
            max-height: 300px;
            overflow: auto;
        }

        .kb-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            border: 1px solid var(--line-soft);
            background: #ffffff;
        }

        .kb-row:hover,
        .kb-row.is-selected {
            border-color: var(--teal);
            background: var(--teal-bg);
        }

        .kb-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--teal);
            flex-shrink: 0;
        }

        .kb-dot.is-late {
            background: var(--red);
        }

        .kb-dot.is-done {
            background: #8da0a8;
        }

        .kb-row-meta {
            flex: 1;
            min-width: 0;
        }

        .kb-row-meta strong {
            display: block;
            font-size: 12px;
        }

        .kb-row-meta small {
            display: block;
            font-size: 11px;
            color: var(--muted);
        }

        .kb-tag {
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
            padding: 2px 8px;
            border-radius: 99px;
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .kb-tag.is-late {
            background: var(--red-bg);
            color: var(--red);
        }

        .kb-detail {
            display: grid;
            gap: 14px;
        }

        .kb-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .kb-detail label,
        .kb-field label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .kb-detail strong {
            display: block;
            font-size: 13px;
        }

        .kb-detail small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-top: 2px;
        }

        .kb-items {
            display: grid;
            gap: 8px;
        }

        .kb-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 7px;
            border: 1px solid var(--line-soft);
        }

        .kb-item-badge {
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
        }

        .kb-form {
            display: grid;
            gap: 16px;
        }

        .kb-cond-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .kb-cond-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid var(--line-soft);
            background: #fafcfc;
        }

        .kb-cond-box strong {
            display: block;
            font-size: 12px;
        }

        .kb-cond-box small {
            display: block;
            font-size: 11px;
            color: var(--muted);
        }

        .kb-row-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .kb-field input,
        .kb-field select {
            width: 100%;
            min-height: 36px;
            padding: 0 10px;
            border-radius: 7px;
            border: 1px solid #cfd9dd;
            background: #ffffff;
            color: var(--ink);
            font-size: 12px;
        }

        .kb-form-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 10px;
            border-top: 1px solid var(--line-soft);
            flex-wrap: wrap;
        }

        .kb-empty {
            padding: 16px;
            text-align: center;
            font-size: 12px;
            color: var(--muted);
        }

        @media (max-width: 960px) {

            .kb-kpis,
            .kb-top-grid,
            .kb-cond-grid,
            .kb-row-3,
            .kb-row-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection