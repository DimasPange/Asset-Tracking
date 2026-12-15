{{--
  resources/views/peminjaman/create.blade.php
  Halaman "Ajukan Peminjaman" (role Peminjam) — HANYA konten utama.
--}}
@extends('layouts.app')

@section('content')
<section id="loanPage" data-testid="loan-page">
  <div class="ln-head">
    <div>
      <p class="ln-eyebrow">PROSES BISNIS <span>·</span> UNIT UA.RUPARUPAMA.AC.ID</p>
      <h1 class="ln-title">Ajukan Peminjaman</h1>
    </div>
    <div class="ln-head-actions">
      <button class="ln-btn ln-btn-outline" id="lnDownloadPdf" type="button" data-href="" data-testid="loan-download-pdf">
        <svg viewBox="0 0 24 24"><path d="M12 4v11M8 11l4 4 4-4M5 20h14" /></svg>
        <span>Unduh formulir PDF</span>
      </button>
      <button class="ln-btn ln-btn-outline" id="lnDuplicateDraft" type="button" data-testid="loan-duplicate-draft">
        <svg viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2" /><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3" /></svg>
        <span>Duplikat draf</span>
      </button>
    </div>
  </div>

  @if ($errors->any())
    <div class="ln-alert" role="alert" data-testid="loan-server-errors">
      <strong>Pengajuan belum bisa dikirim.</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Hapus atribut data-demo="true" dan isi action="..." saat disambungkan ke route store --}}
  <form class="ln-grid" id="loanForm" method="POST" action="" novalidate data-demo="true" data-testid="loan-form">
    @csrf
    <input type="hidden" name="kode_pengajuan" value="{{ $kodePengajuan ?? 'PNJ-2026-0232' }}" />

    {{-- Kolom Kiri: Formulir Pengajuan --}}
    <div class="ln-box" data-testid="loan-form-card">
      <div class="ln-box-head">
        <h2>Formulir pengajuan</h2>
        <code class="ln-code" id="lnCodeBadge" data-testid="loan-code-badge">{{ $kodePengajuan ?? 'PNJ-2026-0232' }}</code>
      </div>

      <div class="ln-box-body">
        <div class="ln-field">
          <label class="ln-label" for="lnKeperluan">Keperluan <b>*</b></label>
          <select id="lnKeperluan" name="keperluan" data-required="Pilih keperluan peminjaman." data-testid="loan-input-keperluan">
            <option value="">Pilih keperluan…</option>
            <option value="akademik" {{ old('keperluan', 'akademik') === 'akademik' ? 'selected' : '' }}>Kegiatan akademik / praktikum</option>
            <option value="kemahasiswaan" {{ old('keperluan') === 'kemahasiswaan' ? 'selected' : '' }}>Kegiatan kemahasiswaan / event</option>
            <option value="operasional" {{ old('keperluan') === 'operasional' ? 'selected' : '' }}>Keperluan operasional unit</option>
          </select>
          <small class="ln-hint">Keperluan menjadi dasar verifikasi petugas gudang.</small>
          <small class="ln-err" data-error-for="keperluan">@error('keperluan'){{ $message }}@enderror</small>
        </div>

        <div class="ln-field">
          <label class="ln-label" for="lnUnit">Unit / kegiatan <b>*</b></label>
          <input
            id="lnUnit"
            name="unit_kegiatan"
            type="text"
            maxlength="150"
            value="{{ old('unit_kegiatan', 'UPT TIK — Pelatihan Digital Marketing Batch 5') }}"
            placeholder="UPT TIK — Pelatihan Digital Marketing Batch 5"
            data-required="Unit / kegiatan wajib diisi."
            data-testid="loan-input-unit"
          />
          <small class="ln-err" data-error-for="unit_kegiatan">@error('unit_kegiatan'){{ $message }}@enderror</small>
        </div>

        <div class="ln-two-col">
          <div class="ln-field">
            <label class="ln-label" for="lnTanggalPinjam">Tanggal pinjam <b>*</b></label>
            <input
              id="lnTanggalPinjam"
              name="tanggal_pinjam"
              type="date"
              value="{{ old('tanggal_pinjam', '2026-04-11') }}"
              data-required="Tanggal pinjam wajib diisi."
              data-testid="loan-input-start-date"
            />
            <small class="ln-err" data-error-for="tanggal_pinjam">@error('tanggal_pinjam'){{ $message }}@enderror</small>
          </div>

          <div class="ln-field">
            <label class="ln-label" for="lnJatuhTempo">Jatuh tempo <b>*</b></label>
            <input
              id="lnJatuhTempo"
              name="jatuh_tempo"
              type="date"
              value="{{ old('jatuh_tempo', '2026-06-11') }}"
              data-required="Jatuh tempo wajib diisi."
              data-testid="loan-input-due-date"
            />
            <small class="ln-err" data-error-for="jatuh_tempo">@error('jatuh_tempo'){{ $message }}@enderror</small>
          </div>
        </div>

        <div class="ln-duration" id="lnDuration" data-testid="loan-duration-info">
          <small class="ln-hint">Default 3 hari. Durasi lebih dari 7 hari perlu persetujuan Kepala BaaK.</small>
          <span class="ln-pill" id="lnDurationPill"></span>
        </div>

        <div class="ln-field">
          <label class="ln-label" for="lnCatatan">Catatan pengambilan</label>
          <textarea
            id="lnCatatan"
            name="catatan"
            rows="3"
            maxlength="500"
            placeholder="Waktu, tempat, dan nama pengantar…"
            data-testid="loan-input-notes"
          >{{ old('catatan', 'Ambil 4 Nov pukul 09.00 di Gudang Lt. 1. Pengantar: Rendi (0812-3456-7890).') }}</textarea>
        </div>

        <div class="ln-field">
          <label class="ln-label" for="lnLokasi">Lokasi pengambilan <b>*</b></label>
          <select id="lnLokasi" name="lokasi_pengambilan" data-required="Pilih lokasi pengambilan." data-testid="loan-input-location">
            <option value="">Pilih lokasi…</option>
            <option value="Gudang Lt. 1" {{ old('lokasi_pengambilan', 'Gudang Lt. 1') === 'Gudang Lt. 1' ? 'selected' : '' }}>Gudang Lt. 1</option>
            <option value="Gudang Lt. 2" {{ old('lokasi_pengambilan') === 'Gudang Lt. 2' ? 'selected' : '' }}>Gudang Lt. 2</option>
            <option value="Lab. Computer R.304" {{ old('lokasi_pengambilan') === 'Lab. Computer R.304' ? 'selected' : '' }}>Lab. Computer R.304</option>
            <option value="TU Rektorat Lt. 3" {{ old('lokasi_pengambilan') === 'TU Rektorat Lt. 3' ? 'selected' : '' }}>TU Rektorat Lt. 3</option>
          </select>
          <small class="ln-err" data-error-for="lokasi_pengambilan">@error('lokasi_pengambilan'){{ $message }}@enderror</small>
        </div>
      </div>

      <div class="ln-box-foot">
        <span class="ln-foot-note">Pengajuan akan diverifikasi petugas gudang sebelum aset dapat diambil.</span>
        <button class="ln-btn ln-btn-primary" id="lnSubmit" type="submit" data-testid="loan-submit-button">
          <svg viewBox="0 0 24 24"><path d="m4 12 16-8-6 16-2-7-8-1Z" /></svg>
          <span>Kirim Pengajuan</span>
        </button>
      </div>
    </div>

    {{-- Kolom Kanan: Keranjang Aset & Aset Serupa --}}
    <div class="ln-side">
      <div class="ln-box" data-testid="loan-cart-card">
        <div class="ln-box-head">
          <h2>Aset yang diajukan</h2>
          <span class="ln-badge" data-testid="loan-cart-count"><i></i><span id="lnCartCount">0 item</span></span>
        </div>

        <div class="ln-box-body">
          <button class="ln-btn ln-btn-dark ln-full" id="lnOpenScan" type="button" data-testid="loan-open-scan">
            <svg viewBox="0 0 24 24"><path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" /></svg>
            <span>Tambah lewat scan QR</span>
          </button>

          <div class="ln-cart" id="lnCart" data-testid="loan-cart-list"></div>
          <small class="ln-err" data-error-for="asset_ids">@error('asset_ids'){{ $message }}@enderror</small>
          <div id="lnHiddenInputs"></div>

          <div class="ln-note" data-testid="loan-rule-note">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v4M12 16h.01" /></svg>
            <p>Hanya aset berstatus <strong>tersedia</strong> dan berkondisi <strong>Baik</strong> yang bisa masuk keranjang. Item tersimpan pada <code>loan_items</code> setelah pengajuan dikirim.</p>
          </div>
        </div>
      </div>

      <div class="ln-box" data-testid="loan-similar-card">
        <div class="ln-box-head">
          <h2>Aset tersedia serupa</h2>
          <span class="ln-sub">di lokasi Anda</span>
        </div>
        <div class="ln-box-body ln-similar" id="lnSimilar" data-testid="loan-similar-list"></div>
      </div>
    </div>
  </form>

  {{-- Modal Scan QR --}}
  <div class="ln-backdrop hidden" id="lnScanModal" role="presentation">
    <div class="ln-dialog" role="dialog" aria-modal="true" aria-labelledby="lnScanTitle" data-testid="loan-scan-modal">
      <button class="ln-close" id="lnCloseScan" type="button" aria-label="Tutup" data-testid="loan-scan-close">
        <svg viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" /></svg>
      </button>
      <p class="ln-eyebrow">TAMBAH ASET</p>
      <h2 id="lnScanTitle">Scan QR aset</h2>

      <div class="ln-scanner" id="lnScanner">
        <div class="ln-scanner-box"></div>
        <div class="ln-scanner-line"></div>
        <small>ARAHKAN KODE QR KE DALAM KOTAK</small>
      </div>

      <div class="ln-field">
        <label class="ln-label" for="lnManualCode">Atau ketik kode aset</label>
        <div class="ln-manual">
          <input id="lnManualCode" type="text" placeholder="AST-2026-0144" autocomplete="off" data-testid="loan-scan-input" />
          <button class="ln-btn ln-btn-primary" id="lnManualAdd" type="button" data-testid="loan-scan-add">Tambah</button>
        </div>
      </div>

      <div class="ln-scan-msg hidden" id="lnScanResult" role="status" data-testid="loan-scan-result"></div>

      <div class="ln-quick">
        <span>Uji coba cepat:</span>
        <div id="lnQuickCodes"></div>
      </div>
    </div>
  </div>
</section>

<style>
  #loanPage {
    --bg: #eff4f6;
    --card: #ffffff;
    --line: #dce4e7;
    --line-soft: #edf1f2;
    --ink: #172938;
    --muted: #6e7f87;
    --teal: #0a8878;
    --teal-dark: #077062;
    --teal-bg: #eaf8f1;
    --navy: #0d2238;
    --navy-hover: #153352;
    --red: #bd3e32;
    --red-bg: #fff5f4;
    padding: 24px 28px;
    color: var(--ink);
  }

  #loanPage, #loanPage *, #loanPage *::before, #loanPage *::after {
    box-sizing: border-box;
  }

  #loanPage .hidden {
    display: none !important;
  }

  #loanPage button, #loanPage input, #loanPage select, #loanPage textarea {
    font: inherit;
  }

  #loanPage button {
    cursor: pointer;
  }

  #loanPage svg {
    width: 16px;
    height: 16px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
  }

  #loanPage .ln-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }

  #loanPage .ln-eyebrow {
    margin: 0;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 10px;
    letter-spacing: 0.14em;
    color: var(--muted);
    text-transform: uppercase;
  }

  #loanPage .ln-eyebrow span {
    padding: 0 5px;
  }

  #loanPage .ln-title {
    margin: 6px 0 0;
    font-size: 28px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -0.03em;
    color: var(--ink);
  }

  #loanPage .ln-head-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  #loanPage .ln-btn {
    min-height: 38px;
    padding: 0 14px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
  }

  #loanPage .ln-full {
    width: 100%;
  }

  #loanPage .ln-btn-outline {
    background: var(--card);
    border: 1px solid #cfd9dd;
    color: var(--ink);
  }

  #loanPage .ln-btn-outline:hover {
    border-color: var(--teal);
    color: var(--teal);
  }

  #loanPage .ln-btn-primary {
    background: var(--teal);
    border: 1px solid var(--teal);
    color: #ffffff;
  }

  #loanPage .ln-btn-primary:hover {
    background: var(--teal-dark);
    border-color: var(--teal-dark);
  }

  #loanPage .ln-btn-dark {
    background: var(--navy);
    border: 1px solid var(--navy);
    color: #ffffff;
  }

  #loanPage .ln-btn-dark:hover {
    background: var(--navy-hover);
  }

  #loanPage .ln-alert {
    margin-bottom: 16px;
    padding: 12px 15px;
    border-radius: 8px;
    border: 1px solid #f0c3bf;
    background: var(--red-bg);
    color: var(--red);
    font-size: 12px;
  }

  #loanPage .ln-alert ul {
    margin: 6px 0 0;
    padding-left: 18px;
  }

  #loanPage .ln-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(300px, 1fr);
    gap: 18px;
    align-items: start;
  }

  #loanPage .ln-side {
    display: grid;
    gap: 18px;
  }

  #loanPage .ln-box {
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(21, 57, 70, 0.03);
    overflow: hidden;
  }

  #loanPage .ln-box-head {
    min-height: 54px;
    padding: 0 18px;
    border-bottom: 1px solid var(--line-soft);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  #loanPage .ln-box-head h2 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
  }

  #loanPage .ln-code {
    padding: 4px 8px;
    border-radius: 5px;
    border: 1px solid var(--line);
    background: #f8fafb;
    color: #354c59;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 11px;
    font-weight: 700;
  }

  #loanPage .ln-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 9px;
    border-radius: 6px;
    border: 1px solid #bde3d3;
    background: var(--teal-bg);
    color: var(--teal-dark);
    font-size: 11px;
    font-weight: 700;
  }

  #loanPage .ln-badge i {
    width: 6px;
    height: 6px;
    border-radius: 2px;
    background: var(--teal);
    display: block;
  }

  #loanPage .ln-sub {
    font-size: 11px;
    color: var(--muted);
  }

  #loanPage .ln-box-body {
    padding: 18px;
  }

  #loanPage .ln-field {
    margin-bottom: 15px;
  }

  #loanPage .ln-field:last-child {
    margin-bottom: 0;
  }

  #loanPage .ln-label {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #263945;
  }

  #loanPage .ln-label b {
    color: var(--red);
  }

  #loanPage input[type="text"],
  #loanPage input[type="date"],
  #loanPage select,
  #loanPage textarea {
    width: 100%;
    min-height: 38px;
    padding: 0 11px;
    border: 1px solid #d3dee1;
    border-radius: 7px;
    background: #ffffff;
    color: var(--ink);
    font-size: 12px;
    outline: none;
  }

  #loanPage textarea {
    min-height: 76px;
    padding: 9px 11px;
    line-height: 1.5;
    resize: vertical;
  }

  #loanPage input:focus,
  #loanPage select:focus,
  #loanPage textarea:focus {
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(10, 136, 120, 0.12);
  }

  #loanPage .ln-invalid {
    border-color: var(--red) !important;
    background: var(--red-bg) !important;
  }

  #loanPage .ln-two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 12px;
  }

  #loanPage .ln-two-col .ln-field {
    margin-bottom: 0;
  }

  #loanPage .ln-duration {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
    padding: 9px 12px;
    border-radius: 7px;
    background: #f8fafb;
    border: 1px solid var(--line-soft);
  }

  #loanPage .ln-hint {
    display: block;
    margin-top: 5px;
    font-size: 11px;
    color: var(--muted);
  }

  #loanPage .ln-duration .ln-hint {
    margin-top: 0;
  }

  #loanPage .ln-err {
    display: block;
    margin-top: 4px;
    font-size: 11px;
    color: var(--red);
  }

  #loanPage .ln-err:empty {
    display: none;
  }

  #loanPage .ln-pill {
    padding: 3px 9px;
    border-radius: 99px;
    font-size: 10px;
    font-weight: 700;
    border: 1px solid #bde3d3;
    background: var(--teal-bg);
    color: var(--teal-dark);
  }

  #loanPage .ln-pill:empty {
    display: none;
  }

  #loanPage .ln-box-foot {
    padding: 14px 18px;
    border-top: 1px solid var(--line-soft);
    background: #f9fbfb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  #loanPage .ln-foot-note {
    font-size: 11px;
    color: var(--muted);
  }

  #loanPage .ln-cart {
    display: grid;
    gap: 9px;
    margin-top: 12px;
  }

  #loanPage .ln-cart-empty {
    padding: 18px 12px;
    border: 1px dashed #cbd6da;
    border-radius: 8px;
    background: #f9fbfb;
    text-align: center;
  }

  #loanPage .ln-cart-empty strong {
    display: block;
    font-size: 12px;
    color: var(--ink);
  }

  #loanPage .ln-cart-empty span {
    display: block;
    margin-top: 3px;
    font-size: 11px;
    color: var(--muted);
  }

  #loanPage .ln-cart-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px 9px 12px;
    border: 1px solid var(--line);
    border-left: 3px solid var(--teal);
    border-radius: 7px;
    background: #ffffff;
  }

  #loanPage .ln-cart-copy {
    flex: 1;
    min-width: 0;
  }

  #loanPage .ln-cart-copy code {
    display: block;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 12px;
    font-weight: 700;
    color: var(--ink);
  }

  #loanPage .ln-cart-copy small {
    display: block;
    margin-top: 2px;
    font-size: 11px;
    color: var(--muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  #loanPage .ln-remove {
    width: 26px;
    height: 26px;
    border: 0;
    border-radius: 6px;
    background: transparent;
    color: var(--muted);
    font-size: 17px;
    line-height: 1;
  }

  #loanPage .ln-remove:hover {
    background: var(--red-bg);
    color: var(--red);
  }

  #loanPage .ln-note {
    margin-top: 12px;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px dashed #cbd6da;
    background: #f9fbfb;
    display: flex;
    gap: 8px;
    color: #4f626a;
    font-size: 11px;
    line-height: 1.5;
  }

  #loanPage .ln-note p {
    margin: 0;
  }

  #loanPage .ln-similar {
    display: grid;
    gap: 9px;
  }

  #loanPage .ln-sim-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border: 1px dashed #cbd6da;
    border-radius: 8px;
  }

  #loanPage .ln-sim-item > div {
    flex: 1;
    min-width: 0;
  }

  #loanPage .ln-sim-item strong {
    display: block;
    font-size: 12px;
    color: var(--ink);
  }

  #loanPage .ln-sim-item small {
    display: block;
    margin-top: 2px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 10px;
    color: var(--muted);
  }

  #loanPage .ln-add {
    min-height: 30px;
    padding: 0 11px;
    border-radius: 6px;
    border: 1px solid #cfd9dd;
    background: #ffffff;
    color: var(--ink);
    font-size: 11px;
    font-weight: 700;
  }

  #loanPage .ln-add:hover:not(:disabled) {
    background: var(--teal);
    border-color: var(--teal);
    color: #ffffff;
  }

  #loanPage .ln-added {
    background: var(--teal-bg);
    border-color: #bde3d3;
    color: var(--teal-dark);
  }

  #loanPage .ln-backdrop {
    position: fixed;
    inset: 0;
    z-index: 60;
    background: rgba(11, 31, 42, 0.5);
    backdrop-filter: blur(4px);
    display: grid;
    place-items: center;
    padding: 16px;
  }

  #loanPage .ln-dialog {
    position: relative;
    width: min(92vw, 430px);
    max-height: 92vh;
    overflow: auto;
    padding: 22px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid var(--line);
    box-shadow: 0 20px 50px rgba(12, 38, 48, 0.25);
  }

  #loanPage .ln-dialog h2 {
    margin: 6px 0 14px;
    font-size: 19px;
    color: var(--ink);
  }

  #loanPage .ln-close {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 50%;
    background: #f1f5f6;
    color: var(--muted);
    display: grid;
    place-items: center;
  }

  #loanPage .ln-scanner {
    position: relative;
    height: 160px;
    margin-bottom: 14px;
    border-radius: 8px;
    background: var(--navy);
    overflow: hidden;
    display: grid;
    place-items: center;
  }

  #loanPage .ln-scanner-box {
    width: 112px;
    height: 112px;
    border: 1px dashed rgba(185, 238, 224, 0.65);
    border-radius: 6px;
  }

  #loanPage .ln-scanner-line {
    position: absolute;
    left: calc(50% - 54px);
    right: calc(50% - 54px);
    top: 50%;
    height: 2px;
    background: #34c6a9;
    box-shadow: 0 0 8px #34c6a9;
  }

  #loanPage .ln-scanner small {
    position: absolute;
    bottom: 10px;
    color: #92c7bc;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 9px;
    letter-spacing: 0.08em;
  }

  #loanPage .ln-manual {
    display: flex;
    gap: 8px;
  }

  #loanPage .ln-manual input {
    flex: 1;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    text-transform: uppercase;
  }

  #loanPage .ln-scan-msg {
    margin-bottom: 12px;
    padding: 8px 10px;
    border-radius: 7px;
    font-size: 11px;
    border: 1px solid #bde3d3;
    background: var(--teal-bg);
    color: var(--teal-dark);
  }

  #loanPage .ln-scan-msg.is-error {
    border-color: #f0c3bf;
    background: var(--red-bg);
    color: var(--red);
  }

  #loanPage .ln-quick {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 11px;
    color: var(--muted);
  }

  #loanPage .ln-quick > div {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
  }

  #loanPage .ln-chip {
    padding: 4px 8px;
    border-radius: 5px;
    border: 1px solid var(--line);
    background: #f8fafb;
    color: var(--teal-dark);
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 10px;
    font-weight: 700;
  }

  @media (max-width: 960px) {
    #loanPage .ln-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 640px) {
    #loanPage {
      padding: 16px 14px;
    }
    #loanPage .ln-two-col {
      grid-template-columns: 1fr;
    }
  }
</style>

<script>
  window.ruparupamaLoanAssets = @json($availableAssets ?? null);
  window.ruparupamaLoanSelected = @json($selectedAssets ?? null);

  (function () {
    "use strict";

    var page = document.getElementById("loanPage");
    if (!page) return;

    var fallbackAssets = [
      { id: 1, kode_barang: "AST-2026-0143", nama_barang: "Proyektor Epson EB-X51", merk: "Epson", kondisi: "Baik", status: "tersedia", lokasi: "Gudang Lt. 1" },
      { id: 2, kode_barang: "AST-2023-0044", nama_barang: "Laptop Lenovo ThinkPad E14", merk: "Lenovo", kondisi: "Baik", status: "tersedia", lokasi: "Gudang Lt. 1" },
      { id: 3, kode_barang: "AST-2026-0144", nama_barang: "Proyektor BenQ MW351", merk: "BenQ", kondisi: "Baik", status: "tersedia", lokasi: "Lab. Computer R.304" }
    ];

    var assets = Array.isArray(window.ruparupamaLoanAssets) && window.ruparupamaLoanAssets.length
      ? window.ruparupamaLoanAssets
      : fallbackAssets;

    var selectedIds = Array.isArray(window.ruparupamaLoanSelected)
      ? window.ruparupamaLoanSelected.map(Number)
      : [1, 2];

    var cartEl = document.getElementById("lnCart");
    var similarEl = document.getElementById("lnSimilar");
    var countEl = document.getElementById("lnCartCount");
    var hiddenEl = document.getElementById("lnHiddenInputs");
    var modalEl = document.getElementById("lnScanModal");
    var manualInput = document.getElementById("lnManualCode");
    var scanResultEl = document.getElementById("lnScanResult");
    var quickCodesEl = document.getElementById("lnQuickCodes");
    var startDateEl = document.getElementById("lnTanggalPinjam");
    var dueDateEl = document.getElementById("lnJatuhTempo");
    var durationPillEl = document.getElementById("lnDurationPill");
    var formEl = document.getElementById("loanForm");

    function updateDuration() {
      if (!startDateEl || !dueDateEl || !durationPillEl) return;
      if (!startDateEl.value || !dueDateEl.value) {
        durationPillEl.textContent = "";
        return;
      }
      var d1 = new Date(startDateEl.value + "T00:00:00");
      var d2 = new Date(dueDateEl.value + "T00:00:00");
      var diffDays = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
      if (isNaN(diffDays)) {
        durationPillEl.textContent = "";
        return;
      }
      if (diffDays < 0) {
        durationPillEl.textContent = "Jatuh tempo lebih awal dari tanggal pinjam";
      } else {
        durationPillEl.textContent = "Durasi: " + (diffDays + 1) + " hari";
      }
    }

    function renderAll() {
      var chosen = assets.filter(function (item) {
        return selectedIds.indexOf(Number(item.id)) !== -1;
      });

      if (countEl) {
        countEl.textContent = chosen.length + " item";
      }

      if (hiddenEl) {
        hiddenEl.innerHTML = chosen.map(function (item) {
          return '<input type="hidden" name="asset_ids[]" value="' + Number(item.id) + '" />';
        }).join("");
      }

      if (cartEl) {
        if (!chosen.length) {
          cartEl.innerHTML = '<div class="ln-cart-empty"><strong>Belum ada aset dipilih</strong><span>Gunakan tombol Scan QR atau pilih dari aset tersedia serupa.</span></div>';
        } else {
          cartEl.innerHTML = chosen.map(function (item) {
            return (
              '<div class="ln-cart-item">' +
                '<div class="ln-cart-copy">' +
                  '<code>' + item.kode_barang + '</code>' +
                  '<small>' + item.nama_barang + ' · ' + item.kondisi + ' · ' + (item.lokasi || "-") + '</small>' +
                '</div>' +
                '<button type="button" class="ln-remove" data-remove-id="' + Number(item.id) + '" aria-label="Hapus ' + item.kode_barang + '">&times;</button>' +
              '</div>'
            );
          }).join("");

          cartEl.querySelectorAll("[data-remove-id]").forEach(function (btn) {
            btn.addEventListener("click", function () {
              var id = Number(btn.getAttribute("data-remove-id"));
              selectedIds = selectedIds.filter(function (x) { return x !== id; });
              renderAll();
            });
          });
        }
      }

      if (similarEl) {
        similarEl.innerHTML = assets.map(function (item) {
          var isAdded = selectedIds.indexOf(Number(item.id)) !== -1;
          var eligible = item.status === "tersedia" && item.kondisi === "Baik";
          return (
            '<div class="ln-sim-item">' +
              '<div>' +
                '<strong>' + item.nama_barang + '</strong>' +
                '<small>' + item.kode_barang + ' · ' + item.status + ' · ' + item.kondisi + ' · ' + (item.lokasi || "-") + '</small>' +
              '</div>' +
              (isAdded
                ? '<button type="button" class="ln-add ln-added" disabled>Dipilih</button>'
                : '<button type="button" class="ln-add" data-add-id="' + Number(item.id) + '" ' + (!eligible ? "disabled" : "") + '>' + (eligible ? "Tambah" : "Tidak tersedia") + '</button>') +
            '</div>'
          );
        }).join("");

        similarEl.querySelectorAll("[data-add-id]").forEach(function (btn) {
          btn.addEventListener("click", function () {
            var id = Number(btn.getAttribute("data-add-id"));
            if (selectedIds.indexOf(id) === -1) {
              selectedIds.push(id);
              renderAll();
            }
          });
        });
      }
    }

    function addAssetByCode(code) {
      var clean = String(code || "").trim().toUpperCase();
      if (!scanResultEl) return;
      scanResultEl.classList.remove("hidden", "is-error");

      if (!clean) {
        scanResultEl.textContent = "Masukkan atau pindai kode aset terlebih dahulu.";
        scanResultEl.classList.add("is-error");
        return;
      }

      var found = assets.find(function (item) {
        return String(item.kode_barang).toUpperCase() === clean;
      });

      if (!found) {
        scanResultEl.textContent = "Kode aset " + clean + " tidak ditemukan.";
        scanResultEl.classList.add("is-error");
        return;
      }

      if (found.status !== "tersedia" || found.kondisi !== "Baik") {
        scanResultEl.textContent = found.kode_barang + " tidak memenuhi syarat (status: " + found.status + ", kondisi: " + found.kondisi + ").";
        scanResultEl.classList.add("is-error");
        return;
      }

      if (selectedIds.indexOf(Number(found.id)) === -1) {
        selectedIds.push(Number(found.id));
        renderAll();
      }

      scanResultEl.textContent = found.kode_barang + " (" + found.nama_barang + ") ditambahkan ke daftar pengajuan.";
    }

    if (quickCodesEl) {
      quickCodesEl.innerHTML = assets.map(function (item) {
        return '<button type="button" class="ln-chip" data-quick-code="' + item.kode_barang + '">' + item.kode_barang + '</button>';
      }).join("");

      quickCodesEl.querySelectorAll("[data-quick-code]").forEach(function (chip) {
        chip.addEventListener("click", function () {
          var code = chip.getAttribute("data-quick-code");
          if (manualInput) manualInput.value = code;
          addAssetByCode(code);
        });
      });
    }

    var openScanBtn = document.getElementById("lnOpenScan");
    var closeScanBtn = document.getElementById("lnCloseScan");
    var manualAddBtn = document.getElementById("lnManualAdd");

    if (openScanBtn && modalEl) {
      openScanBtn.addEventListener("click", function () {
        if (scanResultEl) scanResultEl.classList.add("hidden");
        modalEl.classList.remove("hidden");
        if (manualInput) manualInput.focus();
      });
    }

    if (closeScanBtn && modalEl) {
      closeScanBtn.addEventListener("click", function () {
        modalEl.classList.add("hidden");
      });
    }

    if (modalEl) {
      modalEl.addEventListener("mousedown", function (e) {
        if (e.target === modalEl) modalEl.classList.add("hidden");
      });
    }

    if (manualAddBtn && manualInput) {
      manualAddBtn.addEventListener("click", function () {
        addAssetByCode(manualInput.value);
      });
      manualInput.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
          e.preventDefault();
          addAssetByCode(manualInput.value);
        }
      });
    }

    if (startDateEl) startDateEl.addEventListener("change", updateDuration);
    if (dueDateEl) dueDateEl.addEventListener("change", updateDuration);

    if (formEl) {
      formEl.addEventListener("submit", function (e) {
        if (formEl.getAttribute("data-demo") === "true") {
          e.preventDefault();
          alert("Mode preview aktif. Hapus data-demo=\"true\" dan isi action form saat disambungkan ke controller.");
        }
      });
    }

    window.ruparupamaLoanAddByCode = addAssetByCode;

    updateDuration();
    renderAll();
  })();
</script>
@endsection