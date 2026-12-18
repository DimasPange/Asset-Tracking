@extends('layouts.app')

@section('title', 'Data Aset')
@section('breadcrumb', 'MASTER DATA / ASSET')

@push('styles')
    <style>
        .as-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .as-heading {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
        }

        .as-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 4px;
        }

        .as-title-row h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
        }

        .as-count-badge {
            background: #eef2ff;
            color: #3730a3;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .as-heading-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .as-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: 0.15s ease;
        }

        .as-btn svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
        }

        .as-btn-sm {
            padding: 6px 11px;
            font-size: 0.8rem;
        }

        .as-btn-primary {
            background: #0f766e;
            color: #ffffff;
        }

        .as-btn-primary:hover {
            background: #0d5e58;
        }

        .as-btn-outline {
            background: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }

        .as-btn-outline:hover {
            background: #f8fafc;
        }

        .as-tabs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .as-tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            font-size: 0.82rem;
            font-weight: 500;
            cursor: pointer;
        }

        .as-tab b {
            font-weight: 700;
            color: #0f172a;
        }

        .as-tab.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .as-tab.active b {
            color: #ffffff;
        }

        .as-tab-divider {
            width: 1px;
            height: 18px;
            background: #cbd5e1;
            margin: 0 4px;
        }

        .as-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .as-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .as-search {
            position: relative;
            flex: 1 1 220px;
            display: flex;
            align-items: center;
        }

        .as-search svg {
            position: absolute;
            left: 11px;
            width: 16px;
            height: 16px;
            stroke: #64748b;
            fill: none;
            stroke-width: 1.8;
            pointer-events: none;
        }

        .as-search input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.85rem;
            color: #0f172a;
        }

        .as-select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            font-size: 0.85rem;
            color: #334155;
        }

        .as-selection {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
            font-size: 0.83rem;
            color: #475569;
        }

        .as-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .as-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .as-table th {
            text-align: left;
            padding: 11px 14px;
            background: #f8fafc;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .as-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .as-table tbody tr:hover {
            background: #f8fafc;
        }

        .as-col-check,
        .as-col-photo,
        .as-col-actions {
            width: 64px;
        }

        .as-check {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .as-table-footer {
            padding: 12px 16px;
            font-size: 0.82rem;
            color: #64748b;
            background: #fcfcfd;
        }

        .hidden {
            display: none !important;
        }
    </style>
@endpush

@section('content')
    <section class="as-page" id="assetsPage" data-testid="assets-page">
        <div class="as-heading">
            <div>
                <p class="eyebrow">MASTER DATA <span>·</span> TABEL ASSETS</p>
                <div class="as-title-row">
                    <h1>Data Aset</h1>
                    <span class="as-count-badge" id="asTotalBadge" data-testid="assets-total-badge">
                        {{ $counts['all'] ?? ($assets->count() ?? 0) }} unit terdaftar
                    </span>
                </div>
            </div>

            <div class="as-heading-actions">
                <button class="as-btn as-btn-outline" id="asImportButton" type="button" data-testid="assets-import-button">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 15V4M8 8l4-4 4 4M5 20h14" />
                    </svg> Impor Excel
                </button>
                <input class="hidden" id="asImportInput" type="file" accept=".xlsx,.xls,.csv" />
                <button class="as-btn as-btn-outline" id="asPrintButton" type="button" data-testid="assets-print-button">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2M7 14h10v6H7z" />
                    </svg> Cetak label
                </button>
                <a href="{{ route('assets.create') }}" class="as-btn as-btn-primary" id="asAddButton"
                    data-testid="assets-add-button">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14" />
                    </svg> Tambah aset
                </a>
            </div>
        </div>

        <div class="as-tabs" id="asTabs" role="tablist" aria-label="Filter status aset" data-testid="assets-tabs">
            <button class="as-tab active" type="button" data-tab="semua" data-testid="assets-tab-semua">
                Semua <b data-count="semua">{{ $counts['all'] ?? 0 }}</b>
            </button>
            <button class="as-tab" type="button" data-tab="tersedia" data-testid="assets-tab-tersedia">
                Tersedia <b data-count="tersedia">{{ $counts['tersedia'] ?? 0 }}</b>
            </button>
            <button class="as-tab" type="button" data-tab="dipinjam" data-testid="assets-tab-dipinjam">
                Dipinjam <b data-count="dipinjam">{{ $counts['dipinjam'] ?? 0 }}</b>
            </button>
            <button class="as-tab" type="button" data-tab="perawatan" data-testid="assets-tab-perawatan">
                Perawatan <b data-count="perawatan">{{ $counts['perawatan'] ?? 0 }}</b>
            </button>
            <span class="as-tab-divider" aria-hidden="true"></span>
            <button class="as-tab" type="button" data-tab="rusak" data-testid="assets-tab-rusak">
                Kondisi rusak <b data-count="rusak">{{ $counts['rusak'] ?? 0 }}</b>
            </button>
            <button class="as-tab" type="button" data-tab="telat" data-testid="assets-tab-telat">
                Bekas pinjam telat <b data-count="telat">0</b>
            </button>
        </div>

        <div class="as-card" data-testid="assets-table-card">
            <div class="as-toolbar">
                <label class="as-search">
                    <svg viewBox="0 0 24 24">
                        <circle cx="10.8" cy="10.8" r="6.8" />
                        <path d="m16 16 5 5" />
                    </svg>
                    <input id="asSearch" type="search" placeholder="kode_barang, nama, merk..." aria-label="Cari aset"
                        data-testid="assets-search-input" />
                </label>

                <select class="as-select" id="asCategoryFilter" aria-label="Filter kategori"
                    data-testid="assets-category-filter">
                    <option value="">Semua kategori</option>
                    @foreach ($categories ?? [] as $category)
                        <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                    @endforeach
                </select>

                <select class="as-select" id="asLocationFilter" aria-label="Filter lokasi"
                    data-testid="assets-location-filter">
                    <option value="">Semua lokasi</option>
                    @foreach ($locations ?? [] as $loc)
                        <option value="{{ $loc }}">{{ $loc }}</option>
                    @endforeach
                </select>

                <select class="as-select" id="asSort" aria-label="Urutkan" data-testid="assets-sort-select">
                    <option value="terbaru">Urutkan: terbaru</option>
                    <option value="terlama">Urutkan: terlama</option>
                    <option value="nama">Urutkan: nama A–Z</option>
                    <option value="kode">Urutkan: kode barang</option>
                </select>

                <div class="as-selection">
                    <span data-testid="assets-selected-count"><b id="asSelectedCount">0</b> terpilih</span>
                    <button class="as-btn as-btn-outline as-btn-sm" id="asMaintenanceButton" type="button"
                        data-testid="assets-maintenance-button">Tandai perawatan</button>
                </div>
            </div>

            <div class="as-table-wrap">
                <table class="as-table">
                    <thead>
                        <tr>
                            <th class="as-col-check">
                                <input class="as-check" id="asSelectAll" type="checkbox" aria-label="Pilih semua aset"
                                    data-testid="assets-select-all" />
                            </th>
                            <th class="as-col-photo">FOTO</th>
                            <th class="as-col-code">KODE / QR</th>
                            <th class="as-col-name">NAMA ASET</th>
                            <th>KATEGORI</th>
                            <th>KONDISI</th>
                            <th>STATUS</th>
                            <th>LOKASI</th>
                            <th class="as-col-actions">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="asTableBody" data-testid="assets-table-body">
                        @forelse ($assets ?? [] as $asset)
                            <tr>
                                <td>
                                    <input class="as-check as-row-check" type="checkbox" value="{{ $asset->id }}">
                                </td>
                                <td>
                                    @if ($asset->foto)
                                        <img src="{{ asset('storage/' . $asset->foto) }}" alt="{{ $asset->nama_barang }}"
                                            style="width: 44px; height: 44px; object-fit: cover; border-radius: 8px;">
                                    @else
                                        <div
                                            style="width: 44px; height: 44px; border-radius: 8px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: 0.72rem;">
                                            No Foto
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        @if ($asset->qr_code && Storage::disk('public')->exists($asset->qr_code))
                                            <img src="{{ asset('storage/' . $asset->qr_code) }}" alt="QR {{ $asset->kode_barang }}"
                                                onclick="openQrModal('{{ asset('storage/' . $asset->qr_code) }}', '{{ e($asset->kode_barang) }} - {{ e($asset->nama_barang) }}')"
                                                title="Klik untuk memperbesar QR"
                                                style="width: 44px; height: 44px; object-fit: contain; border: 1px solid #e2e8f0; border-radius: 6px; padding: 2px; background: #fff; cursor: pointer;">
                                        @else
                                            <div
                                                style="width: 44px; height: 44px; border: 1px dashed #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.68rem; color: #64748b;">
                                                No QR
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $asset->kode_barang }}</strong>
                                            <div><small style="color: #64748b;">PNG QR</small></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $asset->nama_barang }}</strong>
                                    <div><small style="color: #64748b;">{{ $asset->merk ?: '-' }}</small></div>
                                </td>
                                <td>{{ $asset->category->nama_kategori ?? '-' }}</td>
                                @php
                                    $kondisi = strtolower((string) $asset->kondisi);
                                    $statusAsli = strtolower((string) $asset->status);

                                    if (in_array($kondisi, ['rusak_berat', 'rusak'], true)) {
                                        $statusTampil = 'tidak tersedia (rusak berat)';
                                        $badgeColor = '#b91c1c';
                                        $badgeBg = '#fef2f2';
                                    } elseif ($kondisi === 'rusak_ringan') {
                                        $statusTampil = $statusAsli === 'dipinjam' ? 'dipinjam (rusak ringan)' : 'perlu cek / rusak ringan';
                                        $badgeColor = '#b45309';
                                        $badgeBg = '#fffbeb';
                                    } else {
                                        $statusTampil = $statusAsli ?: 'tersedia';
                                        $badgeColor = $statusAsli === 'dipinjam' ? '#1d4ed8' : '#047857';
                                        $badgeBg = $statusAsli === 'dipinjam' ? '#eff6ff' : '#ecfdf5';
                                    }
                                @endphp

                                <td>{{ $asset->kondisi }}</td>
                                <td>
                                    <span
                                        style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; color: {{ $badgeColor }}; background: {{ $badgeBg }};">
                                        {{ $statusTampil }}
                                    </span>
                                </td>
                                <td>{{ $asset->lokasi }}</td>
                                <td style="white-space: nowrap;">
                                    <a href="{{ route('assets.edit', $asset->id) }}"
                                        style="margin-right: 8px; font-weight: 600;">Ubah</a>
                                    <form action="{{ route('assets.destroy', $asset->id) }}" method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus aset {{ addslashes($asset->nama_barang) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: none; border: none; color: #dc2626; font-weight: 600; cursor: pointer; padding: 0;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align: center; padding: 24px; color: #64748b;">
                                    Belum ada data aset.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="as-table-footer" id="asTableFooter" data-testid="assets-table-footer">
                Menampilkan {{ isset($assets) ? $assets->count() : 0 }} dari {{ $counts['all'] ?? 0 }} aset
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('asSelectAll');
            const selectedCountEl = document.getElementById('asSelectedCount');

            function updateSelectedCount() {
                const checked = document.querySelectorAll('.as-row-check:checked').length;
                if (selectedCountEl) selectedCountEl.textContent = checked;
            }

            selectAll?.addEventListener('change', function () {
                document.querySelectorAll('.as-row-check').forEach((cb) => {
                    cb.checked = selectAll.checked;
                });
                updateSelectedCount();
            });

            document.querySelectorAll('.as-row-check').forEach((cb) => {
                cb.addEventListener('change', updateSelectedCount);
            });
        });
    </script>
@endpush