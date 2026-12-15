<!--
  =====================================================================
  KONTEN "PINDAI ASET" (Scan QR) — Admin / Petugas
  Satu file: HTML + CSS + JS. Tanpa header, sidebar, footer.
  Tempel seluruh isi file ini di dalam section 'content' pada view Blade Anda.
  Semua class memakai prefix "sc-" agar tidak bentrok dengan CSS layout/Bootstrap.

  Hubungkan ke Laravel:
  1. Isi action="" pada form id="scSessionForm" dengan route proses sesi pindai
     dan tambahkan directive csrf Laravel tepat di bawah tag form.
  2. Hapus atribut data-demo="true" agar form benar-benar terkirim (saat ini = demo).
  3. Data aset: isi variabel JS window.ruparupamaScanAssets dari controller (pakai directive
     json Laravel), bentuk sama seperti demoAssets di bawah. Atau ganti fungsi findAsset()
     dengan fetch ke endpoint pencarian kode aset.
  4. Kamera asli: pasang library (mis. html5-qrcode) di #scViewport lalu panggil
     window.ruparupamaScan(kodeHasilScan) setiap kali kode terbaca.
  Field dikirim: mode (pinjam | kembali | stok), asset_ids[]
  Status: tersedia | dipinjam | perawatan   ·   Kondisi: Baik | Rusak Ringan | Rusak Berat
  =====================================================================
-->
@extends('layouts.app')
@section('content')

    <style>
        @import url("https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap");

        .sc-page {
            --sc-line: #e2e8f0;
            --sc-soft: #f8fafc;
            --sc-green: #0f766e;
            --sc-green-dark: #0d5f58;
            --sc-dark: #0f172a;
            --sc-muted: #64748b;
            --sc-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            padding: 25px 28px 24px;
            color: #0f172a;
            font-family: 'IBM Plex Sans', system-ui, -apple-system, 'Segoe UI', sans-serif
        }

        .sc-page :where(*, *::before, *::after) {
            box-sizing: border-box
        }

        .sc-page :where(button, input, select) {
            font: inherit
        }

        .sc-page :where(button) {
            cursor: pointer
        }

        .sc-page :where(svg) {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8
        }

        .sc-page .sc-hidden {
            display: none !important
        }

        .sc-eyebrow {
            margin: 0;
            color: #7c9098;
            font-family: var(--sc-mono);
            font-size: 10px;
            letter-spacing: .15em
        }

        .sc-eyebrow span {
            padding: 0 6px;
            color: #b5c0c2
        }

        /* Tombol */
        .sc-btn {
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: transform .2s ease, background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .2s ease
        }

        .sc-btn svg {
            width: 15px;
            height: 15px
        }

        .sc-btn-outline {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #1e293b
        }

        .sc-btn-outline:hover {
            border-color: #5eead4;
            color: var(--sc-green);
            transform: translateY(-1px)
        }

        .sc-btn-outline.sc-on {
            border-color: #fcd34d;
            background: #fffbeb;
            color: #92400e
        }

        .sc-btn-primary {
            border: 0;
            background: var(--sc-green);
            color: #fff;
            box-shadow: 0 5px 14px rgba(15, 118, 110, .2)
        }

        .sc-btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            background: var(--sc-green-dark)
        }

        .sc-btn-primary:disabled {
            opacity: .45;
            cursor: not-allowed;
            box-shadow: none
        }

        .sc-btn-block {
            width: 100%;
            min-height: 40px
        }

        /* Header */
        .sc-heading {
            display: flex;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 18px
        }

        .sc-heading h1 {
            margin: 5px 0 0;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -.04em;
            line-height: 1.15
        }

        .sc-tabs {
            display: inline-flex;
            gap: 2px;
            margin-left: auto;
            padding: 3px;
            border: 1px solid var(--sc-line);
            border-radius: 8px;
            background: var(--sc-soft)
        }

        .sc-tab {
            min-height: 32px;
            padding: 0 13px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            transition: background-color .2s ease, color .2s ease, box-shadow .2s ease
        }

        .sc-tab:hover {
            color: var(--sc-green)
        }

        .sc-tab.sc-active {
            background: #fff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .12)
        }

        .sc-heading>.sc-btn {
            margin-left: 14px
        }

        /* Layout */
        .sc-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(320px, 1fr);
            gap: 17px;
            align-items: start
        }

        .sc-col {
            display: grid;
            gap: 17px
        }

        .sc-card {
            border: 1px solid var(--sc-line);
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            overflow: hidden
        }

        .sc-card-header {
            min-height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 0 18px;
            border-bottom: 1px solid var(--sc-line)
        }

        .sc-card-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -.02em
        }

        .sc-card-body {
            padding: 16px 18px
        }

        .sc-meta {
            color: var(--sc-muted);
            font-size: 11px
        }

        .sc-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border: 1px solid var(--sc-line);
            border-radius: 6px;
            background: var(--sc-soft);
            color: #334155;
            font-size: 11px;
            font-weight: 700
        }

        .sc-count i {
            width: 6px;
            height: 6px;
            border-radius: 2px;
            background: #475569
        }

        /* Kamera */
        .sc-camera {
            padding: 0 0 14px
        }

        .sc-viewport {
            position: relative;
            height: 458px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-bottom: 1px solid #1e293b;
            background: #0b1a2a;
            background-image: linear-gradient(rgba(148, 197, 190, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(148, 197, 190, .06) 1px, transparent 1px);
            background-size: 36px 36px;
            transition: filter .3s ease
        }

        .sc-viewport::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, transparent 35%, rgba(2, 6, 23, .55) 100%);
            pointer-events: none
        }

        .sc-viewport.sc-light {
            filter: brightness(1.35)
        }

        .sc-viewport.sc-focusing .sc-target {
            animation: sc-focus .6s ease
        }

        .sc-viewport.sc-flash .sc-target {
            box-shadow: 0 0 0 6px rgba(52, 211, 153, .55), 0 20px 45px rgba(0, 0, 0, .4)
        }

        .sc-cam-top {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            padding: 11px 14px;
            color: #94b8b2;
            font-family: var(--sc-mono);
            font-size: 10px;
            letter-spacing: .12em
        }

        .sc-cam-top span:first-child::before {
            content: "";
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 7px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 8px #34d399;
            animation: sc-pulse 1.8s ease-in-out infinite
        }

        .sc-corner {
            position: absolute;
            z-index: 2;
            width: 38px;
            height: 38px;
            border: 3px solid #34c6a9
        }

        .sc-corner.c1 {
            top: 24px;
            left: 30px;
            border-right: 0;
            border-bottom: 0;
            border-top-left-radius: 6px
        }

        .sc-corner.c2 {
            top: 24px;
            right: 30px;
            border-left: 0;
            border-bottom: 0;
            border-top-right-radius: 6px
        }

        .sc-corner.c3 {
            bottom: 44px;
            left: 30px;
            border-right: 0;
            border-top: 0;
            border-bottom-left-radius: 6px
        }

        .sc-corner.c4 {
            bottom: 44px;
            right: 30px;
            border-left: 0;
            border-top: 0;
            border-bottom-right-radius: 6px
        }

        .sc-target {
            position: relative;
            z-index: 1;
            padding: 24px;
            border-radius: 8px;
            background: #fff;
            line-height: 0;
            box-shadow: 0 20px 45px rgba(0, 0, 0, .4);
            transition: box-shadow .3s ease
        }

        .sc-page .sc-qr-svg {
            display: block;
            width: 216px;
            height: 216px;
            stroke: none;
            fill: initial;
            shape-rendering: crispEdges
        }

        .sc-laser {
            position: absolute;
            z-index: 2;
            left: 15%;
            right: 15%;
            top: 50%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #5eead4, transparent);
            box-shadow: 0 0 12px #5eead4;
            animation: sc-scan 2.6s ease-in-out infinite
        }

        .sc-hint {
            position: absolute;
            z-index: 3;
            left: 14px;
            right: 14px;
            bottom: 10px;
            padding: 9px 12px;
            border: 1px solid rgba(148, 197, 190, .18);
            border-radius: 6px;
            background: rgba(2, 6, 23, .6);
            color: #cbd5e1;
            font-size: 12px;
            text-align: center
        }

        .sc-hint button {
            padding: 0;
            border: 0;
            background: transparent;
            color: #5eead4;
            font-weight: 700
        }

        .sc-hint button:hover {
            text-decoration: underline
        }

        .sc-controls {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 14px 0
        }

        .sc-select,
        .sc-input {
            min-height: 36px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #0f172a;
            font-size: 12px;
            outline: 0;
            transition: border-color .2s ease, box-shadow .2s ease
        }

        .sc-select:focus,
        .sc-input:focus {
            border-color: var(--sc-green);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, .12)
        }

        .sc-controls .sc-select {
            min-width: 215px
        }

        /* Entri manual */
        .sc-manual {
            display: flex;
            gap: 8px
        }

        .sc-manual .sc-input {
            flex: 1;
            min-height: 40px;
            font-family: var(--sc-mono);
            font-size: 13px;
            text-transform: uppercase
        }

        .sc-manual .sc-btn {
            min-height: 40px
        }

        .sc-help {
            margin: 8px 0 0;
            color: var(--sc-muted);
            font-size: 11px
        }

        .sc-help code,
        .sc-check code {
            font-family: var(--sc-mono);
            font-size: 11px
        }

        /* Sesi */
        .sc-session {
            display: grid;
            gap: 8px;
            margin-bottom: 14px
        }

        .sc-session-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 8px 8px 12px;
            border: 1px solid var(--sc-line);
            border-radius: 7px;
            animation: sc-rise .25s ease-out
        }

        .sc-chip {
            padding: 3px 7px;
            border: 1px solid var(--sc-line);
            border-radius: 5px;
            background: var(--sc-soft);
            font-family: var(--sc-mono);
            font-size: 12px;
            font-weight: 600
        }

        .sc-session-item span.sc-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            color: #475569;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap
        }

        .sc-session-item small {
            color: var(--sc-muted);
            font-size: 10px;
            white-space: nowrap
        }

        .sc-remove {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            border: 1px solid var(--sc-line);
            border-radius: 6px;
            background: #fff;
            color: #475569;
            font-size: 15px;
            line-height: 1
        }

        .sc-remove:hover {
            border-color: #fecaca;
            background: #fef2f2;
            color: #dc2626
        }

        .sc-empty {
            padding: 18px 12px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background: var(--sc-soft);
            color: var(--sc-muted);
            font-size: 11px;
            text-align: center
        }

        /* Hasil */
        .sc-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border: 1px solid var(--sc-line);
            border-radius: 6px;
            background: var(--sc-soft);
            color: #334155;
            font-size: 11px;
            font-weight: 700
        }

        .sc-badge i {
            width: 6px;
            height: 6px;
            border-radius: 2px;
            background: currentColor
        }

        .sc-b-tersedia,
        .sc-b-baik {
            border-color: #a7f3d0;
            background: #ecfdf5;
            color: #047857
        }

        .sc-b-dipinjam,
        .sc-b-rusak-ringan {
            border-color: #fcd34d;
            background: #fffbeb;
            color: #92400e
        }

        .sc-b-perawatan {
            border-color: #ddd6fe;
            background: #f5f3ff;
            color: #6d28d9
        }

        .sc-b-rusak-berat,
        .sc-b-invalid {
            border-color: #fecaca;
            background: #fef2f2;
            color: #b91c1c
        }

        .sc-asset {
            display: flex;
            gap: 13px;
            padding: 13px;
            border: 1px solid var(--sc-line);
            border-left: 5px solid var(--sc-green);
            border-radius: 7px
        }

        .sc-asset.sc-warn {
            border-left-color: #d97706
        }

        .sc-asset.sc-bad {
            border-left-color: #dc2626
        }

        .sc-asset-qr {
            flex: 0 0 auto;
            padding: 4px;
            border: 1px solid var(--sc-line);
            border-radius: 6px;
            line-height: 0
        }

        .sc-asset-qr .sc-qr-svg {
            width: 62px;
            height: 62px
        }

        .sc-asset-main {
            flex: 1;
            min-width: 0
        }

        .sc-asset-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px
        }

        .sc-asset-top code {
            display: block;
            font-family: var(--sc-mono);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .03em
        }

        .sc-asset-top strong {
            display: block;
            margin-top: 3px;
            font-size: 14px
        }

        .sc-asset-reg {
            margin: 6px 0 0;
            padding-bottom: 9px;
            border-bottom: 1px dashed var(--sc-line);
            color: var(--sc-muted);
            font-size: 11px
        }

        .sc-asset-reg span {
            font-family: var(--sc-mono)
        }

        .sc-asset-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px 12px;
            margin-top: 9px;
            color: #475569;
            font-size: 11px
        }

        .sc-asset-grid b {
            color: #334155
        }

        .sc-asset-grid span {
            font-family: var(--sc-mono);
            font-size: 10.5px
        }

        .sc-checks {
            margin: 12px 0 0;
            padding: 0;
            list-style: none
        }

        .sc-check {
            display: flex;
            gap: 10px;
            padding: 11px 2px;
            border-bottom: 1px solid var(--sc-line);
            color: #334155;
            font-size: 12px;
            line-height: 1.5
        }

        .sc-check:last-child {
            border-bottom: 0
        }

        .sc-check svg {
            width: 16px;
            height: 16px;
            flex: 0 0 auto;
            margin-top: 2px
        }

        .sc-check.ok svg {
            color: #059669
        }

        .sc-check.warn svg {
            color: #d97706
        }

        .sc-check.fail {
            color: #b91c1c
        }

        .sc-check.fail svg {
            color: #dc2626
        }

        .sc-placeholder {
            padding: 34px 16px;
            color: var(--sc-muted);
            font-size: 12px;
            text-align: center
        }

        .sc-placeholder svg {
            width: 30px;
            height: 30px;
            margin-bottom: 8px;
            color: #94a3b8
        }

        /* Mode daftar: kamera disembunyikan, entri manual di depan */
        .sc-page.sc-list-mode .sc-camera-card {
            display: none
        }

        /* Toast */
        .sc-toast-box {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 60;
            display: grid;
            gap: 8px;
            font-family: 'IBM Plex Sans', system-ui, sans-serif
        }

        .sc-toast {
            min-width: 235px;
            max-width: 360px;
            padding: 12px 14px;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            background: #fff;
            color: #065f46;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .14);
            font-size: 12px;
            animation: sc-rise .25s ease-out
        }

        .sc-toast.sc-t-error {
            border-color: #fecaca;
            color: #b91c1c
        }

        .sc-toast.sc-t-info {
            border-color: #cbd5e1;
            color: #334155
        }

        @keyframes sc-rise {
            from {
                opacity: 0;
                transform: translateY(8px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes sc-scan {

            0%,
            100% {
                transform: translateY(-120px)
            }

            50% {
                transform: translateY(120px)
            }
        }

        @keyframes sc-pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .35
            }
        }

        @keyframes sc-focus {
            0% {
                filter: blur(0)
            }

            40% {
                filter: blur(3px)
            }

            100% {
                filter: blur(0)
            }
        }

        @media (max-width:1100px) {
            .sc-layout {
                grid-template-columns: 1fr
            }

            .sc-heading {
                flex-wrap: wrap
            }

            .sc-tabs {
                margin-left: 0
            }
        }

        @media (max-width:700px) {
            .sc-page {
                padding: 19px 14px
            }

            .sc-heading h1 {
                font-size: 27px
            }

            .sc-heading>div:first-child {
                width: 100%
            }

            .sc-tabs {
                width: 100%;
                overflow-x: auto
            }

            .sc-tab {
                flex: 1;
                white-space: nowrap
            }

            .sc-heading>.sc-btn {
                margin-left: 0;
                width: 100%
            }

            .sc-viewport {
                height: 340px
            }

            .sc-page .sc-target .sc-qr-svg {
                width: 160px;
                height: 160px
            }

            .sc-corner.c1,
            .sc-corner.c3 {
                left: 14px
            }

            .sc-corner.c2,
            .sc-corner.c4 {
                right: 14px
            }

            .sc-controls .sc-select {
                min-width: 0;
                width: 100%
            }

            .sc-controls .sc-btn {
                flex: 1
            }

            .sc-asset-grid {
                grid-template-columns: 1fr
            }

            .sc-toast-box {
                right: 12px;
                bottom: 12px;
                left: 12px
            }

            .sc-toast {
                min-width: 0;
                max-width: none
            }
        }
    </style>



    <section class="sc-page" id="scScanPage" data-testid="scan-page">
        <div class="sc-heading">
            <div>
                <p class="sc-eyebrow">MODUL QRBARCODESCANNER <span>·</span> KODE BATANG: CODE128</p>
                <h1>Pindai Aset</h1>
            </div>
            <div class="sc-tabs" role="tablist" aria-label="Mode pindai" data-testid="scan-mode-tabs">
                <button class="sc-tab sc-active" type="button" role="tab" aria-selected="true" data-mode="pinjam"
                    data-testid="scan-mode-pinjam">Ambil / pinjam</button>
                <button class="sc-tab" type="button" role="tab" aria-selected="false" data-mode="kembali"
                    data-testid="scan-mode-kembali">Pengembalian</button>
                <button class="sc-tab" type="button" role="tab" aria-selected="false" data-mode="stok"
                    data-testid="scan-mode-stok">Cek persediaan</button>
            </div>
            <button class="sc-btn sc-btn-outline" id="scListMode" type="button" aria-pressed="false"
                data-testid="scan-list-mode">
                <svg viewBox="0 0 24 24">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg> <span>Mode daftar</span>
            </button>
        </div>

        <div class="sc-layout">
            <div class="sc-col">
                <div class="sc-card sc-camera-card sc-camera" data-testid="scan-camera-card">
                    <div class="sc-viewport" id="scViewport" data-testid="scan-viewport">
                        <div class="sc-cam-top"><span id="scCamStatus">KAMERA AKTIF</span><span id="scCamInfo">CAM 01 ·
                                1080P · ZOOM 1.0×</span></div>
                        <span class="sc-corner c1"></span><span class="sc-corner c2"></span><span
                            class="sc-corner c3"></span><span class="sc-corner c4"></span>
                        <div class="sc-target" id="scTarget" data-testid="scan-target"></div>
                        <span class="sc-laser"></span>
                        <div class="sc-hint">Arahkan bingkai ke stiker QR pada aset. Pencahayaan rendah? <button
                                type="button" id="scHintLight" data-testid="scan-hint-light">Nyalakan lampu</button>.</div>
                    </div>
                    <div class="sc-controls">
                        <select class="sc-select" id="scCamera" aria-label="Pilih kamera" data-testid="scan-camera-select">
                            <option value="CAM 01">CAM 01 — Laptop integrated</option>
                            <option value="CAM 02">CAM 02 — Webcam USB</option>
                            <option value="CAM 03">CAM 03 — Kamera belakang</option>
                        </select>
                        <button class="sc-btn sc-btn-outline" id="scLight" type="button" aria-pressed="false"
                            data-testid="scan-light-button"><svg viewBox="0 0 24 24">
                                <path d="M9 3h6l-1 6h-4L9 3ZM10 9h4v12h-4z" />
                            </svg> Lampu</button>
                        <button class="sc-btn sc-btn-outline" id="scFocus" type="button"
                            data-testid="scan-focus-button">Fokus ulang</button>
                        <button class="sc-btn sc-btn-primary" id="scSample" type="button"
                            data-testid="scan-sample-button">Pindai sampel</button>
                    </div>
                </div>

                <div class="sc-card" data-testid="scan-manual-card">
                    <div class="sc-card-header">
                        <h2>Entri manual / fallback</h2><span class="sc-meta">Untuk scanner USB handheld atau kode
                            rusak</span>
                    </div>
                    <div class="sc-card-body">
                        <div class="sc-manual">
                            <input class="sc-input" id="scManualCode" type="text" placeholder="AST-2026-0143"
                                autocomplete="off" aria-label="Kode aset" data-testid="scan-manual-input" />
                            <button class="sc-btn sc-btn-primary" id="scManualSubmit" type="button"
                                data-testid="scan-manual-submit">Cari kode</button>
                        </div>
                        <p class="sc-help">Scanner USB mengetik kode lalu menekan Enter — otomatis diproses. Format
                            <code>AST-YYYY-NNNN</code>.
                        </p>
                    </div>
                </div>
            </div>

            <div class="sc-col">
                <form class="sc-card" id="scSessionForm" method="POST" action="" data-demo="true"
                    data-testid="scan-session-card">
                    <input type="hidden" name="mode" id="scModeInput" value="pinjam" />
                    <div id="scHiddenInputs"></div>
                    <div class="sc-card-header">
                        <h2>Sesi pindai</h2><span class="sc-count" data-testid="scan-session-count"><i></i><span
                                id="scSessionCount">0 item</span></span>
                    </div>
                    <div class="sc-card-body">
                        <div class="sc-session" id="scSession" data-testid="scan-session-list"></div>
                        <button class="sc-btn sc-btn-primary sc-btn-block" id="scProcess" type="submit" disabled
                            data-testid="scan-process-button">Proses 0 item</button>
                    </div>
                </form>

                <div class="sc-card" data-testid="scan-result-card">
                    <div class="sc-card-header">
                        <h2>Hasil pindai</h2><span class="sc-badge sc-hidden" id="scResultBadge"
                            data-testid="scan-result-badge"><i></i><span></span></span>
                    </div>
                    <div class="sc-card-body" id="scResult" data-testid="scan-result-body"></div>
                </div>
            </div>
        </div>
    </section>
@endsection

<script>
    (function () {
        "use strict";
        var page = document.getElementById("scScanPage");
        if (!page || page.getAttribute("data-ready") === "1") return;
        page.setAttribute("data-ready", "1");

        /* ---------- Data contoh — di Laravel isi window.ruparupamaScanAssets dari controller ---------- */
        var demoAssets = [
            { id: 10, kode_barang: "AST-2026-0143", qr_code: "AST-2026-0143", nama_barang: "Proyektor Epson EB-X51", seri: "X51-B-2214", kondisi: "Baik", status: "tersedia", lokasi: "Lab.Computer R.304", peminjam: null, jumlah_peminjaman: 61, registrasi: "2026", unit: "UA 03.02.01", catatan: "Baterai remot perlu diisi — catat saat pengembalian (loan_items.kondisi_kembali)" },
            { id: 11, kode_barang: "AST-2026-0144", qr_code: "AST-2026-0144", nama_barang: "Proyektor BenQ MW351", seri: "MW351-0144", kondisi: "Baik", status: "tersedia", lokasi: "Lab.Computer R.304", peminjam: null, jumlah_peminjaman: 22, registrasi: "2026", unit: "UA 03.02.01", catatan: "" },
            { id: 8, kode_barang: "AST-2023-0044", qr_code: "AST-2023-0044", nama_barang: "Laptop Lenovo ThinkPad E25", seri: "TP-E25-4412", kondisi: "Baik", status: "dipinjam", lokasi: "Lab. Jaringan R.201", peminjam: "Rendi Saputra", jumlah_peminjaman: 48, registrasi: "2023", unit: "UA 03.01.04", catatan: "" },
            { id: 7, kode_barang: "AST-2025-0011", qr_code: "AST-2025-0011", nama_barang: "Sound System Portable", seri: "SP-1177", kondisi: "Baik", status: "dipinjam", lokasi: "Gudang Lt. 2 · Rak M-02", peminjam: "Rendi Saputra", jumlah_peminjaman: 35, registrasi: "2025", unit: "UA 02.04.01", catatan: "" },
            { id: 13, kode_barang: "AST-2025-0120", qr_code: "AST-2025-0120", nama_barang: "Speaker Aktif JBL EON", seri: "EON-0120", kondisi: "Rusak Ringan", status: "tersedia", lokasi: "Lab.Computer R.304", peminjam: null, jumlah_peminjaman: 17, registrasi: "2025", unit: "UA 02.04.02", catatan: "Suara pecah di volume tinggi" },
            { id: 5, kode_barang: "AST-2024-0399", qr_code: "AST-2024-0399", nama_barang: "Kamera Mirrorless", seri: "A6400-0399", kondisi: "Rusak Ringan", status: "perawatan", lokasi: "Ruang Teknisi AV", peminjam: null, jumlah_peminjaman: 29, registrasi: "2024", unit: "UA 02.03.01", catatan: "" }
        ];
        var server = window.ruparupamaScanAssets;
        var assets = Array.isArray(server) && server.length ? server : demoAssets;
        var MODES = {
            pinjam: { label: "siap keluar", rule: "Ambil / pinjam" },
            kembali: { label: "siap kembali", rule: "Pengembalian" },
            stok: { label: "tercatat", rule: "Cek persediaan" }
        };
        var mode = "pinjam";
        var session = []; // daftar id aset
        var sampleIndex = 0;

        var el = function (id) { return document.getElementById(id); };
        var viewport = el("scViewport"), resultEl = el("scResult"), badge = el("scResultBadge"), sessionEl = el("scSession"), manual = el("scManualCode");

        /* ---------- Util ---------- */
        function esc(v) { return String(v == null ? "" : v).replace(/[&<>'"]/g, function (c) { return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "'": "&#39;", '"': "&quot;" })[c]; }); }
        function slug(v) { return String(v).toLowerCase().replace(/\s+/g, "-"); }
        function findAsset(code) { var c = String(code).trim().toUpperCase(); return assets.find(function (a) { return String(a.kode_barang).toUpperCase() === c || String(a.qr_code || "").toUpperCase() === c; }); }
        function byId(id) { return assets.find(function (a) { return Number(a.id) === Number(id); }); }

        var toastBox = null;
        function toast(message, type) {
            if (!toastBox) { toastBox = document.createElement("div"); toastBox.className = "sc-toast-box"; toastBox.setAttribute("aria-live", "polite"); document.body.appendChild(toastBox); }
            var t = document.createElement("div");
            t.className = "sc-toast" + (type ? " sc-t-" + type : "");
            t.textContent = message;
            toastBox.appendChild(t);
            while (toastBox.children.length > 3) toastBox.removeChild(toastBox.firstChild);
            window.setTimeout(function () { t.remove(); }, 2800);
        }

        // QR dekoratif dari kode (ganti dengan gambar qr_code asli dari Laravel)
        function qrSvg(code) {
            var cells = "", seed = 0, i, x, y, origins = [[0, 0], [14, 0], [0, 14]];
            for (i = 0; i < code.length; i++) seed = (seed * 31 + code.charCodeAt(i)) >>> 0;
            for (y = 0; y < 21; y++) {
                for (x = 0; x < 21; x++) {
                    var on = null;
                    origins.forEach(function (o) {
                        var lx = x - o[0], ly = y - o[1];
                        if (lx >= -1 && lx <= 7 && ly >= -1 && ly <= 7) { var inside = lx >= 0 && lx <= 6 && ly >= 0 && ly <= 6; on = inside && (lx === 0 || lx === 6 || ly === 0 || ly === 6 || (lx >= 2 && lx <= 4 && ly >= 2 && ly <= 4)); }
                    });
                    if (on === null) { seed = (seed * 1103515245 + 12345) >>> 0; on = (seed >>> 16) % 2 === 0; }
                    if (on) cells += '<rect x="' + x + '" y="' + y + '" width="1" height="1"/>';
                }
            }
            return '<svg class="sc-qr-svg" viewBox="-1 -1 23 23" aria-hidden="true"><rect x="-1" y="-1" width="23" height="23" fill="#fff"/><g fill="#0f172a">' + cells + "</g></svg>";
        }
        var ICON = {
            ok: '<svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" /></svg>',
            warn: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v4M12 16h.01" /></svg>',
            fail: '<svg viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" /></svg>'
        };

        /* ---------- Validasi per mode ---------- */
        // return { ok: bool, checks: [{type, html}] }
        function evaluate(a) {
            var checks = [{ type: "ok", html: "QR valid · kode cocok dengan <code>assets.qr_code</code>" }];
            var ok = true;
            var status = String(a.status).toLowerCase();
            if (mode === "pinjam") {
                if (status === "tersedia") checks.push({ type: "ok", html: "Status <code>tersedia</code> — tidak ada pinjaman terbuka" });
                else { ok = false; checks.push({ type: "fail", html: "Status <code>" + esc(status) + "</code> — aset tidak bisa dipinjam" + (a.peminjam ? " (dipinjam " + esc(a.peminjam) + ")" : "") }); }
                if (a.kondisi === "Baik") checks.push({ type: "ok", html: "Kondisi <b>Baik</b> — layak keluar gudang" });
                else { ok = false; checks.push({ type: "fail", html: "Kondisi <b>" + esc(a.kondisi) + "</b> — hanya aset berkondisi Baik yang boleh keluar" }); }
            } else if (mode === "kembali") {
                if (status === "dipinjam") checks.push({ type: "ok", html: "Pinjaman terbuka ditemukan" + (a.peminjam ? " · peminjam " + esc(a.peminjam) : "") });
                else { ok = false; checks.push({ type: "fail", html: "Status <code>" + esc(status) + "</code> — tidak ada pinjaman terbuka untuk dikembalikan" }); }
            } else {
                checks.push({ type: "ok", html: "Tercatat di lokasi <b>" + esc(a.lokasi) + "</b> · status <code>" + esc(status) + "</code>" });
                if (a.kondisi !== "Baik") checks.push({ type: "warn", html: "Kondisi <b>" + esc(a.kondisi) + "</b> — pertimbangkan tandai perawatan" });
            }
            if (a.catatan) checks.push({ type: "warn", html: esc(a.catatan) });
            return { ok: ok, checks: checks };
        }

        /* ---------- Render ---------- */
        function renderTarget(code) { el("scTarget").innerHTML = qrSvg(code); }

        function renderResult(a, ev) {
            if (!a) {
                resultEl.innerHTML = '<div class="sc-placeholder" data-testid="scan-result-empty">' + ICON.warn + "<div>Belum ada hasil. Pindai QR atau ketik kode aset.</div></div>";
                badge.classList.add("sc-hidden");
                return;
            }
            var status = String(a.status).toLowerCase();
            badge.className = "sc-badge sc-b-" + slug(status);
            badge.querySelector("span").textContent = status.charAt(0).toUpperCase() + status.slice(1);
            var cls = "sc-asset" + (ev.ok ? (ev.checks.some(function (c) { return c.type === "warn"; }) ? " sc-warn" : "") : " sc-bad");
            resultEl.innerHTML =
                '<div class="' + cls + '" data-testid="scan-result-asset"><span class="sc-asset-qr">' + qrSvg(a.kode_barang) + '</span><div class="sc-asset-main">' +
                '<div class="sc-asset-top"><div><code data-testid="scan-result-code">' + esc(a.kode_barang) + "</code><strong>" + esc(a.nama_barang) + '</strong></div><span class="sc-badge sc-b-' + slug(a.kondisi) + '"><i></i>' + esc(a.kondisi) + "</span></div>" +
                '<p class="sc-asset-reg">Teregistrasi ' + esc(a.registrasi) + " · unit <span>" + esc(a.unit) + "</span></p>" +
                '<div class="sc-asset-grid"><div><b>Peminjam</b> — <span>' + esc(a.peminjam || (status === "tersedia" ? "tersedia di rak" : "-")) + '</span></div><div><b>Lokasi</b> ' + esc(a.lokasi) + '</div><div><b>Seri</b> <span>' + esc(a.seri) + '</span></div><div><b>Peminjaman</b> <span>' + esc(a.jumlah_peminjaman) + "×</span></div></div>" +
                "</div></div>" +
                '<ul class="sc-checks" data-testid="scan-result-checks">' + ev.checks.map(function (c) { return '<li class="sc-check ' + c.type + '">' + ICON[c.type] + "<span>" + c.html + "</span></li>"; }).join("") + "</ul>";
        }

        function renderInvalid(code) {
            badge.className = "sc-badge sc-b-invalid";
            badge.querySelector("span").textContent = "Tidak dikenal";
            resultEl.innerHTML = '<ul class="sc-checks" data-testid="scan-result-checks"><li class="sc-check fail">' + ICON.fail + "<span>Kode <code>" + esc(code) + "</code> tidak cocok dengan <code>assets.qr_code</code> mana pun. Periksa stiker atau ketik ulang.</span></li></ul>";
        }

        function renderSession() {
            el("scSessionCount").textContent = session.length + " item";
            sessionEl.innerHTML = session.length ? session.map(function (id) {
                var a = byId(id);
                return '<div class="sc-session-item" data-testid="scan-session-item-' + esc(a.kode_barang) + '"><span class="sc-chip">' + esc(a.kode_barang) + '</span><span class="sc-name">' + esc(a.nama_barang) + "</span><small>" + MODES[mode].label + '</small><button class="sc-remove" type="button" data-remove="' + a.id + '" aria-label="Hapus ' + esc(a.kode_barang) + '" data-testid="scan-session-remove-' + esc(a.kode_barang) + '">×</button></div>';
            }).join("") : '<div class="sc-empty" data-testid="scan-session-empty">Belum ada item di sesi ini. Pindai aset untuk menambahkan.</div>';
            var btn = el("scProcess");
            btn.disabled = !session.length;
            btn.textContent = "Proses " + session.length + " item";
            el("scModeInput").value = mode;
            el("scHiddenInputs").innerHTML = session.map(function (id) { return '<input type="hidden" name="asset_ids[]" value="' + esc(id) + '" />'; }).join("");
        }

        /* ---------- Alur pindai ---------- */
        function handleScan(code) {
            var raw = String(code || "").trim().toUpperCase();
            if (!raw) { toast("Masukkan kode aset terlebih dahulu.", "error"); return { ok: false }; }
            renderTarget(raw);
            viewport.classList.add("sc-flash");
            window.setTimeout(function () { viewport.classList.remove("sc-flash"); }, 450);
            var a = findAsset(raw);
            if (!a) { renderInvalid(raw); toast("Kode " + raw + " tidak dikenal", "error"); return { ok: false }; }
            var ev = evaluate(a);
            renderResult(a, ev);
            if (!ev.ok) { toast(a.kode_barang + " tidak memenuhi syarat " + MODES[mode].rule.toLowerCase(), "error"); return { ok: false }; }
            if (session.indexOf(Number(a.id)) !== -1) { toast(a.kode_barang + " sudah ada di sesi", "info"); return { ok: true, duplicate: true }; }
            session.push(Number(a.id));
            renderSession();
            toast(a.kode_barang + " ditambahkan · " + MODES[mode].label, "");
            return { ok: true };
        }
        // Hook untuk library kamera: window.ruparupamaScan("AST-2026-0143")
        window.ruparupamaScan = handleScan;

        function submitManual() { if (handleScan(manual.value).ok) manual.value = ""; manual.focus(); }
        el("scManualSubmit").addEventListener("click", submitManual);
        manual.addEventListener("keydown", function (e) { if (e.key === "Enter") { e.preventDefault(); submitManual(); } });

        el("scSample").addEventListener("click", function () {
            var a = assets[sampleIndex % assets.length];
            sampleIndex += 1;
            handleScan(a.kode_barang);
        });

        /* ---------- Kontrol kamera (simulasi) ---------- */
        function toggleLight() {
            var on = !viewport.classList.contains("sc-light");
            viewport.classList.toggle("sc-light", on);
            el("scLight").classList.toggle("sc-on", on);
            el("scLight").setAttribute("aria-pressed", String(on));
            el("scHintLight").textContent = on ? "Matikan lampu" : "Nyalakan lampu";
        }
        el("scLight").addEventListener("click", toggleLight);
        el("scHintLight").addEventListener("click", toggleLight);
        el("scFocus").addEventListener("click", function () {
            viewport.classList.remove("sc-focusing");
            void viewport.offsetWidth;
            viewport.classList.add("sc-focusing");
            window.setTimeout(function () { viewport.classList.remove("sc-focusing"); }, 650);
        });
        el("scCamera").addEventListener("change", function () {
            el("scCamInfo").textContent = this.value + " · 1080P · ZOOM 1.0×";
            toast("Kamera diganti ke " + this.options[this.selectedIndex].text, "info");
        });

        /* ---------- Tab mode & mode daftar ---------- */
        page.querySelectorAll(".sc-tab").forEach(function (tab) {
            tab.addEventListener("click", function () {
                var next = tab.getAttribute("data-mode");
                if (next === mode) return;
                var hadItems = session.length;
                mode = next;
                session = [];
                page.querySelectorAll(".sc-tab").forEach(function (t) { var on = t === tab; t.classList.toggle("sc-active", on); t.setAttribute("aria-selected", String(on)); });
                renderSession();
                renderResult(null);
                toast("Mode " + MODES[mode].rule + (hadItems ? " · sesi sebelumnya dikosongkan" : ""), "info");
            });
        });
        el("scListMode").addEventListener("click", function () {
            var on = !page.classList.contains("sc-list-mode");
            page.classList.toggle("sc-list-mode", on);
            this.setAttribute("aria-pressed", String(on));
            this.querySelector("span").textContent = on ? "Mode kamera" : "Mode daftar";
            if (on) manual.focus();
        });

        /* ---------- Sesi ---------- */
        sessionEl.addEventListener("click", function (e) {
            var b = e.target.closest("[data-remove]");
            if (!b) return;
            var a = byId(b.getAttribute("data-remove"));
            session = session.filter(function (id) { return id !== Number(b.getAttribute("data-remove")); });
            renderSession();
            if (a) toast(a.kode_barang + " dihapus dari sesi", "info");
        });
        el("scSessionForm").addEventListener("submit", function (e) {
            if (!session.length) { e.preventDefault(); toast("Sesi masih kosong.", "error"); return; }
            if (this.getAttribute("data-demo") === "true") {
                e.preventDefault();
                toast(session.length + " item diproses (" + MODES[mode].rule + ") — demo", "");
                session = [];
                renderSession();
            }
        });

        /* ---------- Awal: tampilkan contoh seperti referensi ---------- */
        renderTarget(assets[0].kode_barang);
        renderSession();
        handleScan(assets[0].kode_barang);
        sampleIndex = 1;
        if (toastBox) toastBox.innerHTML = "";
    }());
</script>