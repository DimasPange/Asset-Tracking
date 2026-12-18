@extends('layouts.app')

@section('content')
    <style>
        .rk-print-sheet {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 14mm;
            }

            nav,
            aside,
            header,
            footer,
            .sidebar,
            .navbar,
            .topbar,
            .rk-screen-only,
            .rk-toolbar {
                display: none !important;
            }

            html,
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                color: #0f172a !important;
                font-size: 11pt !important;
            }

            .rk-page {
                background: #ffffff !important;
                padding: 0 !important;
                min-height: auto !important;
            }

            .rk-container {
                max-width: 100% !important;
                margin: 0 !important;
            }

            .rk-print-sheet {
                display: block !important;
            }

            .rk-report-kop {
                border-bottom: 2px solid #0f172a;
                padding-bottom: 10px;
                margin-bottom: 16px;
                display: flex;
                justify-content: space-between;
                align-items: flex-end;
            }

            .rk-report-title {
                margin: 2px 0 0;
                font-size: 18pt;
                font-weight: 700;
                color: #0f172a;
            }

            .rk-report-sub {
                margin: 2px 0 0;
                font-size: 9.5pt;
                color: #475569;
            }

            .rk-report-meta {
                text-align: right;
                font-size: 9pt;
                color: #475569;
            }

            .rk-report-section {
                margin-bottom: 16px;
            }

            .rk-report-heading {
                margin: 0 0 8px;
                font-size: 11pt;
                font-weight: 700;
                color: #0f172a;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }

            .rk-print-table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 9.5pt !important;
            }

            .rk-print-table th,
            .rk-print-table td {
                border: 1px solid #cbd5e1 !important;
                padding: 7px 9px !important;
                text-align: left !important;
                vertical-align: top !important;
                background: #ffffff !important;
                color: #0f172a !important;
            }

            .rk-print-table th {
                background: #f1f5f9 !important;
                font-weight: 700 !important;
            }

            .rk-print-table tr {
                break-inside: avoid;
            }
        }

        .rk-page {
            --bg-page: #f3f6f5;
            --bg-card: #ffffff;
            --bg-soft: #f8faf9;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --accent-green: #0f766e;
            --accent-green-dark: #115e59;
            --accent-blue: #2563eb;
            --accent-amber: #d97706;
            --accent-purple: #7c3aed;
            --accent-red: #dc2626;

            background-color: var(--bg-page);
            color: var(--text-main);
            padding: 20px 24px 32px;
            min-height: calc(100vh - 64px);
        }

        .rk-page,
        .rk-page * {
            box-sizing: border-box;
        }

        .rk-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .rk-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 20px;
        }

        .rk-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .rk-title {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-main);
        }

        .rk-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .rk-select {
            height: 38px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            cursor: pointer;
        }

        .rk-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .rk-btn-outline {
            background-color: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .rk-btn-outline:hover {
            background-color: var(--bg-soft);
        }

        .rk-btn-primary {
            background-color: var(--accent-green);
            color: #ffffff;
            border: 1px solid var(--accent-green);
        }

        .rk-btn-primary:hover {
            background-color: var(--accent-green-dark);
        }

        .rk-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .rk-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 18px 20px;
        }

        .rk-kpi-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .rk-kpi-value {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .rk-kpi-value.is-green {
            color: var(--accent-green);
        }

        .rk-kpi-value.is-red {
            color: var(--accent-red);
        }

        .rk-kpi-sub {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .rk-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(0, 1fr);
            gap: 16px;
            margin-bottom: 18px;
        }

        .rk-card-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 18px;
        }

        .rk-card-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .rk-card-meta {
            font-size: 12px;
            color: var(--text-muted);
        }

        .rk-bar-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 14px;
            height: 250px;
            padding: 24px 8px 8px;
            border-bottom: 1px solid var(--border-color);
        }

        .rk-bar-item {
            flex: 1;
            max-width: 96px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }

        .rk-bar-value {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .rk-bar-fill {
            width: 100%;
            border-radius: 6px 6px 0 0;
            min-height: 6px;
            transition: height 0.25s ease;
        }

        .rk-bar-label {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-align: center;
            line-height: 1.3;
        }

        .rk-status-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .rk-status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 14px;
            background-color: var(--bg-soft);
            border: 1px solid #eef2f1;
            border-radius: 10px;
            font-size: 13px;
        }

        .rk-status-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--text-main);
        }

        .rk-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            display: inline-block;
        }

        .rk-status-count {
            font-weight: 800;
            color: var(--text-main);
        }

        .rk-progress-box {
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
        }

        .rk-progress-top {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .rk-progress-track {
            width: 100%;
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .rk-progress-bar {
            height: 100%;
            background-color: var(--accent-green);
            border-radius: 999px;
        }

        .rk-progress-note {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 14px;
            line-height: 1.4;
        }

        .rk-btn-block {
            width: 100%;
            justify-content: center;
            background-color: #0f172a;
            color: #ffffff;
            border: 1px solid #0f172a;
        }

        .rk-btn-block:hover {
            background-color: #1e293b;
        }

        .rk-table-wrap {
            overflow-x: auto;
        }

        .rk-page table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .rk-page th,
        .rk-page td {
            padding: 11px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .rk-page th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            background-color: var(--bg-soft);
        }

        @media (max-width: 1024px) {
            .rk-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .rk-main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .rk-page {
                padding: 14px;
            }

            .rk-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .rk-page {
                background: #ffffff;
                padding: 0;
            }

            .rk-toolbar,
            .rk-btn-block {
                display: none !important;
            }

            .rk-card {
                box-shadow: none;
                break-inside: avoid;
            }
        }
    </style>

    @php
        $totalItemPinjam = $totalItemPinjam ?? 0;
        $rataItemPerPengajuan = $rataItemPerPengajuan ?? 0;
        $persenTepatWaktu = $persenTepatWaktu ?? 0;
        $persenPemanfaatan = $persenPemanfaatan ?? 0;
        $jumlahAsetBermasalah = $jumlahAsetBermasalah ?? 0;
        $rincianMasalah = $rincianMasalah ?? '0 rusak berat, 0 dalam perawatan';
        $kategoriStats = $kategoriStats ?? collect();
        $maxKategori = max(1, (int) ($kategoriStats->max('total') ?? 1));
        $barColors = ['#0f766e', '#2563eb', '#b45309', '#7c3aed', '#dc2626', '#475569'];

        $asetBaik = $asetBaik ?? 0;
        $asetRusakRingan = $asetRusakRingan ?? 0;
        $asetRusakBerat = $asetRusakBerat ?? 0;
        $asetDipinjam = $asetDipinjam ?? 0;
        $totalAset = max(0, (int) ($totalAset ?? 0));
        $asetSiapPakai = max(0, $totalAset - $asetRusakBerat);
        $persenSiap = $totalAset > 0 ? round(($asetSiapPakai / $totalAset) * 100) : 0;

        $totalDendaNominal = $totalDendaNominal ?? 0;
        $dendaBelumBayar = $dendaBelumBayar ?? 0;
        $rekapTransaksi = $rekapTransaksi ?? collect();
    @endphp

    <div class="rk-page">
        <div class="rk-container">
            {{-- Tampilan dashboard di layar --}}
            <div class="rk-screen-only">
                <div class="rk-header">
                    <div>
                        <div class="rk-eyebrow">Laporan &amp; Mutasi Aset</div>
                        <h1 class="rk-title">Rekap &amp; Laporan</h1>
                    </div>

                    <form method="GET" action="{{ url()->current() }}" class="rk-toolbar">
                        <select name="periode" class="rk-select" onchange="this.form.submit()">
                            <option value="semua" {{ ($periode ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Periode
                            </option>
                            <option value="bulan_ini" {{ ($periode ?? '') === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini
                            </option>
                            <option value="semester_ini" {{ ($periode ?? '') === 'semester_ini' ? 'selected' : '' }}>Semester
                                Ini</option>
                        </select>

                        <button type="button" onclick="window.print()" class="rk-btn rk-btn-outline">
                            Cetak
                        </button>

                        <a href="{{ route('admin.denda.index') }}" class="rk-btn rk-btn-primary">
                            Data Denda
                        </a>
                    </form>
                </div>

                <div class="rk-kpi-grid">
                    <div class="rk-card">
                        <div class="rk-kpi-label">Total Item Dipinjam</div>
                        <div class="rk-kpi-value">{{ number_format($totalItemPinjam, 0, ',', '.') }}</div>
                        <div class="rk-kpi-sub">item &middot; rata-rata
                            {{ number_format($rataItemPerPengajuan, 1, ',', '.') }}
                            item per pengajuan</div>
                    </div>

                    <div class="rk-card">
                        <div class="rk-kpi-label">Tepat Waktu</div>
                        <div class="rk-kpi-value is-green">{{ number_format($persenTepatWaktu, 1, ',', '.') }}%</div>
                        <div class="rk-kpi-sub">pengembalian sesuai jatuh tempo</div>
                    </div>

                    <div class="rk-card">
                        <div class="rk-kpi-label">Tingkat Pemanfaatan</div>
                        <div class="rk-kpi-value">{{ number_format($persenPemanfaatan, 1, ',', '.') }}%</div>
                        <div class="rk-kpi-sub">aset aktif dipinjam / total aset</div>
                    </div>

                    <div class="rk-card">
                        <div class="rk-kpi-label">Aset Rusak / Perawatan</div>
                        <div class="rk-kpi-value is-red">{{ number_format($jumlahAsetBermasalah, 0, ',', '.') }}</div>
                        <div class="rk-kpi-sub">{{ $rincianMasalah }}</div>
                    </div>
                </div>

                <div class="rk-main-grid">
                    <div class="rk-card">
                        <div class="rk-card-head">
                            <h2 class="rk-card-title">Peminjaman per kategori</h2>
                            <span class="rk-card-meta">{{ number_format($totalItemPinjam, 0, ',', '.') }} item
                                tercatat</span>
                        </div>

                        @if ($kategoriStats->isNotEmpty())
                            <div class="rk-bar-chart">
                                @foreach ($kategoriStats as $idx => $kat)
                                    @php
                                        $val = (int) ($kat->total ?? 0);
                                        $heightPct = round(($val / $maxKategori) * 100);
                                        $color = $barColors[$idx % count($barColors)];
                                    @endphp
                                    <div class="rk-bar-item">
                                        <span class="rk-bar-value">{{ $val }}</span>
                                        <div class="rk-bar-fill"
                                            style="height: {{ max(4, $heightPct) }}%; background-color: {{ $color }};"></div>
                                        <span class="rk-bar-label">{{ $kat->nama_kategori }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="rk-kpi-sub">Belum ada data peminjaman per kategori.</p>
                        @endif
                    </div>

                    <div class="rk-card">
                        <div class="rk-card-head">
                            <h2 class="rk-card-title">Kondisi &amp; status aset</h2>
                            <span class="rk-card-meta">total {{ $totalAset }} aset</span>
                        </div>

                        <div class="rk-status-list">
                            <div class="rk-status-row">
                                <span class="rk-status-left"><span class="rk-dot" style="background:#0f766e;"></span>
                                    Kondisi
                                    Baik</span>
                                <span class="rk-status-count">{{ $asetBaik }}</span>
                            </div>
                            <div class="rk-status-row">
                                <span class="rk-status-left"><span class="rk-dot" style="background:#d97706;"></span> Rusak
                                    Ringan</span>
                                <span class="rk-status-count">{{ $asetRusakRingan }}</span>
                            </div>
                            <div class="rk-status-row">
                                <span class="rk-status-left"><span class="rk-dot" style="background:#dc2626;"></span> Rusak
                                    Berat</span>
                                <span class="rk-status-count">{{ $asetRusakBerat }}</span>
                            </div>
                            <div class="rk-status-row">
                                <span class="rk-status-left"><span class="rk-dot" style="background:#2563eb;"></span> Sedang
                                    Dipinjam</span>
                                <span class="rk-status-count">{{ $asetDipinjam }}</span>
                            </div>
                        </div>

                        <div class="rk-progress-box">
                            <div class="rk-progress-top">
                                <span>Kesiapan Aset</span>
                                <span>{{ $persenSiap }}%</span>
                            </div>
                            <div class="rk-progress-track">
                                <div class="rk-progress-bar" style="width: {{ $persenSiap }}%;"></div>
                            </div>
                            <p class="rk-progress-note">
                                {{ $asetSiapPakai }} dari {{ $totalAset }} aset tidak dalam status rusak berat &middot;
                                Total
                                denda: Rp {{ number_format($totalDendaNominal, 0, ',', '.') }} (belum bayar: Rp
                                {{ number_format($dendaBelumBayar, 0, ',', '.') }}).
                            </p>
                            <a href="{{ route('admin.pengajuan.index') }}" class="rk-btn rk-btn-block">
                                Lihat Pengajuan &amp; Verifikasi
                            </a>
                        </div>
                    </div>
                </div>

                <div class="rk-card">
                    <div class="rk-card-head">
                        <h2 class="rk-card-title">Ringkasan Transaksi Terbaru</h2>
                        <span class="rk-card-meta">loans &middot; loan__items &middot; fines</span>
                    </div>

                    <div class="rk-table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode Pinjam</th>
                                    <th>Peminjam</th>
                                    <th>Status</th>
                                    <th>Jml Item</th>
                                    <th>Kondisi Kembali</th>
                                    <th>Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekapTransaksi as $loan)
                                    <tr>
                                        <td><strong>{{ $loan->kode_pinjam }}</strong></td>
                                        <td>{{ $loan->user->name ?? '-' }}</td>
                                        <td>{{ $loan->status }}</td>
                                        <td>{{ $loan->items_count ?? $loan->items->count() }}</td>
                                        <td>
                                            @foreach ($loan->items as $item)
                                                {{ $item->asset->nama_barang ?? 'Aset #' . $item->asset_id }}
                                                ({{ $item->kondisi_kembali ?? '-' }}){{ !$loop->last ? ', ' : '' }}
                                            @endforeach
                                        </td>
                                        <td>
                                            @if ($loan->fine)
                                                Rp {{ number_format($loan->fine->total_denda, 0, ',', '.') }}
                                                ({{ $loan->fine->status_bayar }})
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">Belum ada data rekap transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Format laporan tabel khusus saat cetak --}}
            <div class="rk-print-sheet">
                <div class="rk-report-kop">
                    <div>
                        <div class="rk-eyebrow">Inventaris &amp; Aset</div>
                        <h1 class="rk-report-title">Laporan Rekapitulasi Peminjaman &amp; Kondisi Aset</h1>
                        <p class="rk-report-sub">Periode: {{ ucfirst(str_replace('_', ' ', $periode ?? 'semua')) }}</p>
                    </div>
                    <div class="rk-report-meta">
                        <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
                        <div>Petugas: {{ auth()->user()->name ?? 'Admin' }}</div>
                    </div>
                </div>

                <div class="rk-report-section">
                    <h2 class="rk-report-heading">1. Ringkasan Indikator &amp; Kondisi Aset</h2>
                    <table class="rk-print-table">
                        <thead>
                            <tr>
                                <th>Indikator</th>
                                <th>Nilai / Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Total Item Dipinjam</td>
                                <td>{{ number_format($totalItemPinjam, 0, ',', '.') }} item</td>
                                <td>Rata-rata {{ number_format($rataItemPerPengajuan, 1, ',', '.') }} item per pengajuan
                                </td>
                            </tr>
                            <tr>
                                <td>Ketepatan Waktu Kembali</td>
                                <td>{{ number_format($persenTepatWaktu, 1, ',', '.') }}%</td>
                                <td>Pengembalian tepat atau sebelum jatuh tempo</td>
                            </tr>
                            <tr>
                                <td>Tingkat Pemanfaatan Aset</td>
                                <td>{{ number_format($persenPemanfaatan, 1, ',', '.') }}%</td>
                                <td>{{ $asetDipinjam }} dipinjam dari {{ $totalAset }} total aset</td>
                            </tr>
                            <tr>
                                <td>Kondisi Aset</td>
                                <td>Baik: {{ $asetBaik }} | Rusak Ringan: {{ $asetRusakRingan }} | Rusak Berat:
                                    {{ $asetRusakBerat }}
                                </td>
                                <td>Bermasalah/perawatan: {{ $jumlahAsetBermasalah }} ({{ $rincianMasalah }})</td>
                            </tr>
                            <tr>
                                <td>Rekap Denda</td>
                                <td>Rp {{ number_format($totalDendaNominal, 0, ',', '.') }}</td>
                                <td>Belum dibayar: Rp {{ number_format($dendaBelumBayar, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="rk-report-section">
                    <h2 class="rk-report-heading">2. Rekap Peminjaman per Kategori</h2>
                    <table class="rk-print-table">
                        <thead>
                            <tr>
                                <th style="width: 45px;">No</th>
                                <th>Kategori Aset</th>
                                <th style="width: 140px;">Jumlah Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategoriStats as $i => $kat)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $kat->nama_kategori }}</td>
                                    <td>{{ number_format((int) ($kat->total ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="rk-report-section">
                    <h2 class="rk-report-heading">3. Rincian Transaksi Peminjaman, Kondisi Kembali &amp; Denda</h2>
                    <table class="rk-print-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Kode Pinjam</th>
                                <th>Peminjam</th>
                                <th>Status</th>
                                <th>Kondisi Kembali</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapTransaksi as $idx => $loan)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $loan->kode_pinjam }}</td>
                                    <td>{{ $loan->user->name ?? '-' }}</td>
                                    <td>{{ ucfirst($loan->status) }}</td>
                                    <td>
                                        @forelse ($loan->items as $item)
                                            {{ $item->asset->nama_barang ?? 'Aset #' . $item->asset_id }}
                                            ({{ $item->kondisi_kembali ?? '-' }}){{ !$loop->last ? ', ' : '' }}
                                        @empty
                                            -
                                        @endforelse
                                    </td>
                                    <td>
                                        @if ($loan->fine)
                                            Rp {{ number_format($loan->fine->total_denda, 0, ',', '.') }}
                                            ({{ str_replace('_', ' ', $loan->fine->status_bayar) }})
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Belum ada data transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection