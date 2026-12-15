@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'DASHBOARD')

@section('content')
  <section class="page-heading" data-testid="dashboard-page-heading">
    <div>
      <p class="eyebrow">UNIVERSITAS RUPARUPAMA <span>·</span> BARANG MILIK KAMPUS</p>
      <div class="heading-row">
        <h1>Dashboard</h1>
        <time datetime="2026-11-02" data-testid="dashboard-date">Senin, 2 Nov 2026</time>
      </div>
    </div>
    <div class="heading-actions">
      <label class="period-select">
        <select id="periodSelect" aria-label="Pilih periode">
          <option>Periode: Semester Ganjil 2026/2027</option>
          <option>Periode: Semester Genap 2025/2026</option>
          <option>Periode: Tahun 2026</option>
        </select>
      </label>
      <button class="secondary-button" id="exportButton" type="button" data-testid="export-report-button">
        <svg viewBox="0 0 24 24">
          <path d="M12 3v12M8 11l4 4 4-4M5 20h14" />
        </svg> Ekspor rekap
      </button>
      <button class="primary-button" id="scanAssetButton" type="button" data-testid="scan-asset-button">
        <svg viewBox="0 0 24 24">
          <path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
        </svg> Pindai aset
      </button>
    </div>
  </section>

  <section class="metric-grid" data-testid="metric-grid">
    <article class="metric-card">
      <p>TOTAL ASET TERDAFTAR</p><strong>1.284</strong><span>+37 unit diregistrasi bulan ini</span>
    </article>
    <article class="metric-card">
      <p>STATUS TERSEDIA</p><strong>968</strong><span>75,4% dari total aset</span>
      <div class="metric-bar"><i style="width:75.4%"></i></div>
    </article>
    <article class="metric-card">
      <p>SEDANG DIPINJAM</p><strong>246</strong><span>19,2% · 12 jatuh tempo hari ini</span>
      <div class="metric-bar amber"><i style="width:19.2%"></i></div>
    </article>
    <article class="metric-card alert">
      <p>PERLU PERAWATAN</p><strong>70</strong><span>5,4% · 8 di antaranya rusak berat</span>
      <div class="metric-bar red"><i style="width:5.4%"></i></div>
    </article>
  </section>

  <div class="dashboard-grid">
    <section class="panel requests-panel" data-testid="requests-panel">
      <div class="panel-header">
        <div>
          <h2>Perlu tindak lanjut <span class="waiting-badge"><b>▣</b> 18 pengajuan menunggu verifikasi</span></h2>
        </div>
        <button class="text-button" id="allRequestsButton" type="button">Semua Pengajuan <svg viewBox="0 0 24 24">
            <path d="m9 18 6-6-6-6" />
          </svg></button>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>KODE PINJAM</th>
              <th>PEMINJAM</th>
              <th>ASET</th>
              <th>TGL. PINJAM</th>
              <th>STATUS</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="requestTable">
            <tr data-search="PNJ-2026-0231 nadia puspita mikroskop binokuler fisika">
              <td><code>PNJ-2026-0231</code></td>
              <td><strong>Nadia Puspita</strong><small>NIM 220157 · Fisika</small></td>
              <td>Mikroskop<br />Binokuler ×3</td>
              <td>2 Nov</td>
              <td><span class="status submitted"><i></i>Diajukan</span></td>
              <td><button class="row-action verify-button" type="button" data-name="Nadia Puspita">Verifikasi</button></td>
            </tr>
            <tr data-search="PNJ-2026-0230 bagus wirawan oscilloscope teknik elektro">
              <td><code>PNJ-2026-0230</code></td>
              <td><strong>Bagas Wirawan</strong><small>NIM 210448 · Teknik Elektro</small></td>
              <td>Oscilloscope<br />×1</td>
              <td>2 Nov</td>
              <td><span class="status submitted"><i></i>Diajukan</span></td>
              <td><button class="row-action verify-button" type="button" data-name="Bagas Wirawan">Verifikasi</button></td>
            </tr>
            <tr data-search="PNJ-2026-0210 dwi aryo kamera mirrorless komputer">
              <td><code>PNJ-2026-0210</code></td>
              <td><strong>Dwi Aryo</strong><small>NIP 19870312 · Prodi Ilmu Komputer</small></td>
              <td>Kamera<br />Mirrorless ×1</td>
              <td>27 Okt</td>
              <td><span class="status borrowed"><i></i>Dipinjam</span></td>
              <td><button class="row-action remind-button" type="button" data-name="Dwi Aryo">Ingatkan</button></td>
            </tr>
          </tbody>
        </table>
        <div class="empty-search hidden" id="emptySearch">Tidak ada pengajuan yang cocok dengan pencarian.</div>
      </div>
    </section>

    <aside class="panel condition-panel" data-testid="condition-panel">
      <div class="panel-header">
        <h2>Kondisi aset</h2><span class="panel-total">1.284 unit</span>
      </div>
      <div class="condition-bar">
        <i class="good" style="width:86.7%"></i>
        <i class="light-damage" style="width:9.8%"></i>
        <i class="heavy-damage" style="width:3.5%"></i>
      </div>
      <div class="condition-legend">
        <span><i class="good"></i>Baik — 1.107</span>
        <span><i class="light-damage"></i>Rusak ringan — 126</span>
        <span><i class="heavy-damage"></i>Rusak berat — 51</span>
      </div>
      <div class="category-list">
        <h3>ASET PER KATEGORI</h3>
        <div class="category-item"><span>Elektronika &amp; Laboratorium <b>342</b></span><i style="width:87%"></i></div>
        <div class="category-item blue"><span>Informatika &amp; Jaringan <b>298</b></span><i style="width:76%"></i></div>
        <div class="category-item gold"><span>Audio Visual <b>214</b></span><i style="width:55%"></i></div>
        <div class="category-item purple"><span>Furnitur <b>210</b></span><i style="width:54%"></i></div>
        <div class="category-item red"><span>Sports &amp; Outdoor <b>121</b></span><i style="width:31%"></i></div>
      </div>
    </aside>
  </div>

  <div class="lower-grid">
    <section class="panel due-panel" data-testid="due-panel">
      <div class="panel-header">
        <h2>Jatuh tempo &amp; terlambat</h2>
        <button class="text-button" type="button" data-toast="Membuka daftar jatuh tempo">Lihat semua <svg viewBox="0 0 24 24">
            <path d="m9 18 6-6-6-6" />
          </svg></button>
      </div>
      <div class="due-item">
        <span class="due-date today">02<span>NOV</span></span>
        <div><strong>12 pengembalian jatuh tempo hari ini</strong><small>Termasuk 4 aset laboratorium</small></div>
        <span class="due-count">12</span>
      </div>
      <div class="due-item">
        <span class="due-date late">31<span>OKT</span></span>
        <div><strong>7 pengembalian terlambat</strong><small>Estimasi denda Rp 425.000</small></div>
        <span class="due-count red-count">7</span>
      </div>
    </section>

    <section class="panel activity-panel" data-testid="activity-panel">
      <div class="panel-header">
        <h2>Aktivitas inventaris</h2><span class="panel-total">Hari ini</span>
      </div>
      <div class="activity-item">
        <span class="activity-icon green"><svg viewBox="0 0 24 24">
            <path d="M4 9h16v11H4zM7 9V6h10v3M9 13h6" />
          </svg></span>
        <div><strong>3 aset baru ditambahkan</strong><small>Oleh Admin · 09:42</small></div>
      </div>
      <div class="activity-item">
        <span class="activity-icon blue"><svg viewBox="0 0 24 24">
            <path d="m5 12 4 4L19 6" />
          </svg></span>
        <div><strong>Pengembalian diverifikasi</strong><small>Proyektor Epson EB-X51 · 08:55</small></div>
      </div>
    </section>
  </div>
@endsection