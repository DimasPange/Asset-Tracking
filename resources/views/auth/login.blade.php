<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Masuk ke Ruparupama Inventaris & Aset" />
  <title>Masuk · Ruparupama Inventaris &amp; Aset</title>
  <link rel="stylesheet" href="lte/css/style.css" />
</head>

<body>
  <div class="login-page" id="loginPage">
    <div class="login-view" id="loginView">
      <section class="brand-panel" aria-label="Informasi Ruparupama">
        <div class="brand-panel-glow" aria-hidden="true"></div>
        <header class="brand-header">
          <div class="brand-logo" aria-hidden="true"><svg viewBox="0 0 24 24">
              <path d="M8 3.5h8M5.5 7v10A1.5 1.5 0 0 0 7 18.5h10a1.5 1.5 0 0 0 1.5-1.5V7M8 7v4h8V7M9 15h6" />
            </svg></div>
          <div class="brand-copy">
            <p class="brand-title">Ruparupama</p>
            <p class="brand-subtitle">INVENTARIS <span>&amp;</span> ASET</p>
          </div>
        </header>

        <div class="brand-hero">
          <p class="eyebrow">UNIT PENUNJANG AKADEMIK <span>•</span> BARANG MILIK KAMPUS</p>
          <h1>Satu kode QR untuk<br />setiap aset kampus.</h1>
          <p class="brand-description">Catat, telusuri, dan rawat siklus pinjam aset laboratorium — dari pengajuan,
            persetujuan, sampai denda keterlambatan.</p>
        </div>

        <div class="asset-visual">
          <div class="qr-frame" aria-label="Pratinjau kode QR aset">
            <div class="qr-code" aria-hidden="true"></div>
          </div>
          <div class="asset-line" aria-hidden="true"></div>
          <p class="asset-code">AST-2026-0143 <span>•</span> PROYEKTOR EPSON EB-X51 <span>•</span> LAB. R.304</p>
        </div>

        <ul class="feature-list">
          <li><span class="feature-check"><svg viewBox="0 0 24 24">
                <path d="m5 12 4 4L19 6" />
              </svg></span>
            <p><strong>Telusur cepat.</strong> Pindai stiker QR pada aset untuk membuka kondisi, lokasi, dan riwayat
              peminjamannya.</p>
          </li>
          <li><span class="feature-check"><svg viewBox="0 0 24 24">
                <path d="m5 12 4 4L19 6" />
              </svg></span>
            <p><strong>Alur tiga peran.</strong> Admin, petugas gudang, dan peminjam punya layar yang berbeda.</p>
          </li>
          <li><span class="feature-check"><svg viewBox="0 0 24 24">
                <path d="m5 12 4 4L19 6" />
              </svg></span>
            <p><strong>Denda otomatis.</strong> Keterlambatan dihitung dari tanggal jatuh tempo × tarif per hari.</p>
          </li>
        </ul>
        <div class="brand-footer"><span>RU / ASSET CONTROL</span><span>v2.4.0 · LARAVEL EDITION</span></div>
      </section>

      <main class="login-panel" aria-label="Form login">
        <div class="panel-top-actions"><span class="system-status"><i></i> Sistem online</span><button
            class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti tema"><svg id="themeIcon"
              viewBox="0 0 24 24">
              <path d="M21 12.8A8.5 8.5 0 1 1 11.2 3 6.7 6.7 0 0 0 21 12.8Z" />
            </svg></button></div>
        <div class="login-card">
          <div class="login-card-heading">
            <p class="eyebrow">MASUK</p>
            <h2>Masuk ke akun kampus Anda</h2>
            <p>Masuk dengan akun SSO kampus. Peran menentukan menu yang Anda lihat.</p>
          </div>

          <div class="role-section">
            <p class="field-label">Akun per peran</p>
            <div class="role-grid" id="roleSelector">
              <button class="role-card selected" type="button" data-role="admin" aria-pressed="true"><svg
                  viewBox="0 0 24 24">
                  <path d="M12 3 20 6v5c0 5-3.4 8.6-8 10-4.6-1.4-8-5-8-10V6l8-3Zm-3 9 2 2 4-4" />
                </svg><span>Admin</span></button>
              <button class="role-card" type="button" data-role="petugas" aria-pressed="false"><svg viewBox="0 0 24 24">
                  <path d="M4 8.5h16v11H4zM8 8.5V6h8v2.5M9 13h6" />
                </svg><span>Petugas</span></button>
              <button class="role-card" type="button" data-role="peminjam" aria-pressed="false"><svg
                  viewBox="0 0 24 24">
                  <circle cx="12" cy="8" r="3" />
                  <path d="M5 20c.7-3.5 2.9-5.5 7-5.5s6.3 2 7 5.5" />
                </svg><span>Peminjam</span></button>
            </div>
            <p class="role-description" id="roleDescription">Kelola master data, kategori, pengguna, dan verifikasi
              pengajuan.</p>
          </div>

          <!-- <form id="loginForm">
            <label class="form-field"><span class="field-label">Email</span><span class="input-wrap"><svg
                  viewBox="0 0 24 24">
                  <rect x="3" y="5" width="18" height="14" rx="2" />
                  <path d="m3 7 9 6 9-6" />
                </svg><input id="email" type="email" autocomplete="email"
                  value="rakesh.arifianto@ruparupama.ac.id" /></span></label>
            <label class="form-field"><span class="field-label">Kata sandi</span><span class="input-wrap"><svg
                  viewBox="0 0 24 24">
                  <rect x="4" y="10" width="16" height="11" rx="2" />
                  <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                </svg><input id="password" type="password" autocomplete="current-password" value="admin123" /><button
                  class="input-action" id="togglePassword" type="button" aria-label="Tampilkan kata sandi"><svg
                    id="eyeIcon" viewBox="0 0 24 24">
                    <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg></button></span></label>
            <div class="form-options"><label class="remember-option"><input id="rememberDevice" type="checkbox"
                  checked /><span class="checkmark"><svg viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6" />
                  </svg></span><span>Ingatkan saya di perangkat ini</span></label><button class="forgot-link"
                id="forgotLink" type="button">Lupa sandi?</button></div>
            <button class="submit-button" id="submitLogin" type="submit"><svg viewBox="0 0 24 24">
                <path d="M10 17 15 12 10 7M15 12H3M21 4v16" />
              </svg><span>Masuk</span></button>
          </form> -->
          <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Input Email -->
            <label class="form-field">
              <span class="field-label">Email</span>
              <span class="input-wrap">
                <svg viewBox="0 0 24 24">
                  <rect x="3" y="5" width="18" height="14" rx="2" />
                  <path d="m3 7 9 6 9-6" />
                </svg>
                <input id="email" type="email" name="email"
                  value="{{ old('email', 'rakesh.arifianto@ruparupama.ac.id') }}" autocomplete="email" required
                  autofocus />
              </span>
              @error('email')
                <span class="error-message"
                  style="color: #ef4444; font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
              @enderror
            </label>

            <!-- Input Kata Sandi -->
            <label class="form-field">
              <span class="field-label">Kata sandi</span>
              <span class="input-wrap">
                <svg viewBox="0 0 24 24">
                  <rect x="4" y="10" width="16" height="11" rx="2" />
                  <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                </svg>
                <input id="password" type="password" name="password" autocomplete="current-password" required />
                <button class="input-action" id="togglePassword" type="button" aria-label="Tampilkan kata sandi">
                  <svg id="eyeIcon" viewBox="0 0 24 24">
                    <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </button>
              </span>
              @error('password')
                <span class="error-message"
                  style="color: #ef4444; font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
              @enderror
            </label>

            <!-- Opsi Tambahan -->
            <div class="form-options">
              <label class="remember-option">
                <input id="rememberDevice" type="checkbox" name="remember" checked />
                <span class="checkmark"><svg viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6" />
                  </svg></span>
                <span>Ingatkan saya di perangkat ini</span>
              </label>
              <button class="forgot-link" id="forgotLink" type="button">Lupa sandi?</button>
            </div>

            <!-- Tombol Submit -->
            <button class="submit-button" id="submitLogin" type="submit">
              <svg viewBox="0 0 24 24">
                <path d="M10 17 15 12 10 7M15 12H3M21 4v16" />
              </svg>
              <span>Masuk</span>
            </button>
          </form>
          <!-- uuu -->
          <div class="login-note"><svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="9" />
              <path d="M12 11v5M12 8h.01" />
            </svg>
            <p>Akun disinkronkan dari SSO kampus setiap pukul 04.00. Ganti peran akun di layar <strong>Pengguna &amp;
                Peran</strong>.</p>
          </div>
          <div class="demo-helper">
            <div class="helper-heading"><svg viewBox="0 0 24 24">
                <path d="m14.5 6.5 3-3 3 3-3 3M13 8 5 16a2.8 2.8 0 0 0 4 4l8-8M7 17l-2-2" />
              </svg><span>Credential demo</span><span class="helper-caption">klik untuk isi cepat</span></div>
            <div class="helper-pills"><button type="button" data-autofill="admin">Admin</button><button type="button"
                data-autofill="petugas">Petugas</button><button type="button" data-autofill="peminjam">Peminjam</button>
            </div>
          </div>
        </div>
        <p class="panel-footer">© 2026 Ruparupama <span>•</span> Pusat Bantuan <span>•</span> Kebijakan Privasi</p>
      </main>
    </div>
    <!-- yayayaya -->
    <!-- <section class="dashboard-shell hidden" id="dashboardView" aria-label="Demo dashboard">
      <div class="dashboard-topline">
        <div class="dashboard-brand-mark"><svg viewBox="0 0 24 24">
            <path d="M4 12h4M16 12h4M12 4v4M12 16v4M7.5 7.5l2 2M14.5 14.5l2 2M16.5 7.5l-2 2M9.5 14.5l-2 2" />
          </svg></div><span>DEMO DASHBOARD</span><button class="dashboard-logout" id="logoutDemo" type="button"><svg
            viewBox="0 0 24 24">
            <path d="m12 19-7-7 7-7M5 12h14" />
          </svg> Kembali ke login</button>
      </div>
      <div class="dashboard-content">
        <div class="dashboard-welcome">
          <div>
            <p class="eyebrow">AKSES DEMO BERHASIL</p>
            <h2 id="dashboardGreeting">Selamat datang, Admin.</h2>
            <p>Ini adalah preview alur setelah login. Dashboard Laravel Anda siap dikembangkan.</p>
          </div>
          <div class="dashboard-role-badge"><svg viewBox="0 0 24 24">
              <path d="m5 12 4 4L19 6" />
            </svg><span id="dashboardRole">Admin</span></div>
        </div>
        <div class="dashboard-stats">
          <div class="stat-card"><span>Total aset</span><strong>4.850</strong><small>+12% bulan ini</small></div>
          <div class="stat-card"><span>Aset tersedia</span><strong>4.120</strong><small class="success-text">Siap
              dipinjam</small></div>
          <div class="stat-card"><span>Sedang dipinjam</span><strong>730</strong><small>Perlu dipantau</small></div>
        </div>
        <div class="dashboard-preview-grid">
          <div class="dashboard-panel">
            <div class="panel-heading"><span>Aktivitas terbaru</span><svg viewBox="0 0 24 24">
                <path d="m9 18 6-6-6-6" />
              </svg></div>
            <div class="activity-row"><span class="activity-dot green"></span>
              <div><strong>Proyektor Epson EB-X51</strong><small>Dipinjam oleh Lab R.304 · 2 menit lalu</small></div>
            </div>
            <div class="activity-row"><span class="activity-dot amber"></span>
              <div><strong>Kursi lipat aula</strong><small>Menunggu verifikasi pengembalian</small></div>
            </div>
          </div>
          <div class="scanner-card"><svg viewBox="0 0 24 24">
              <path
                d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
            </svg><span>Pindai aset berikutnya</span><small>Arahkan kamera ke kode QR</small></div>
        </div>
      </div>
    </section>

    <div class="modal-backdrop hidden" id="forgotModal" role="presentation">
      <div class="forgot-modal" role="dialog" aria-modal="true" aria-labelledby="forgotTitle"><button
          class="modal-close" id="closeForgot" type="button" aria-label="Tutup dialog"><svg viewBox="0 0 24 24">
            <path d="m6 6 12 12M18 6 6 18" />
          </svg></button>
        <div class="modal-icon"><svg viewBox="0 0 24 24">
            <path d="m14.5 6.5 3-3 3 3-3 3M13 8 5 16a2.8 2.8 0 0 0 4 4l8-8M7 17l-2-2" />
          </svg></div>
        <p class="eyebrow">BANTUAN AKUN</p>
        <h2 id="forgotTitle">Lupa kata sandi?</h2>
        <p>Masukkan email kampus Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>
        <form id="resetForm"><label class="form-field"><span class="field-label">Email kampus</span><span
              class="input-wrap"><svg viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m3 7 9 6 9-6" />
              </svg><input id="resetEmail" type="email"
                value="rakesh.arifianto@ruparupama.ac.id" /></span></label><button class="submit-button"
            type="submit">Kirim tautan reset <svg viewBox="0 0 24 24">
              <path d="m9 18 6-6-6-6" />
            </svg></button></form>
      </div>
    </div>-->
    <!-- <div class="toast-container" id="toastContainer" aria-live="polite"></div> -->
  </div>
  <script src="lte/js/script.js"></script>
</body>

</html>