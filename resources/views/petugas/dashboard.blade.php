<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Dashboard Ruparupama Inventaris & Aset" />
  <title>Dashboard · Ruparupama Inventaris &amp; Aset</title>
  <link rel="stylesheet" href="{{ asset('lte/css/dashboard.css') }}">
</head>

<body>
  <div class="dashboard-app" id="dashboardApp">
    <aside class="sidebar" id="sidebar" data-testid="dashboard-sidebar">
      <div class="sidebar-brand" data-testid="dashboard-brand">
        <div class="brand-logo" aria-hidden="true"><svg viewBox="0 0 24 24">
            <path d="M8 3.5h8M5.5 7v10A1.5 1.5 0 0 0 7 18.5h10a1.5 1.5 0 0 0 1.5-1.5V7M8 7v4h8V7M9 15h6" />
          </svg></div>
        <div><strong>Ruparupama</strong><span>INVENTARIS <b>&amp;</b> ASET</span></div>
      </div>
      <nav class="sidebar-nav" aria-label="Navigasi dashboard">
        <div class="nav-group">
          <p class="nav-label">UTAMA</p><button class="nav-item active" type="button" data-nav="Dashboard"
            data-testid="nav-dashboard"><svg viewBox="0 0 24 24">
              <rect x="4" y="4" width="6" height="6" />
              <rect x="14" y="4" width="6" height="6" />
              <rect x="4" y="14" width="6" height="6" />
              <rect x="14" y="14" width="6" height="6" />
            </svg><span>Dashboard
              {{ collect(explode(' ', auth()->user()->name))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('') }}</span></button>
        </div>
        <div class="nav-group">
          <p class="nav-label">INVENTARIS</p><button class="nav-item" type="button" data-nav="Data Aset"
            data-testid="nav-assets"><svg viewBox="0 0 24 24">
              <path d="M4 9h16v11H4zM7 9V6h10v3M9 13h6" />
            </svg><span>Data Aset</span><em>1.284</em></button><button class="nav-item" type="button"
            data-nav="Kategori" data-testid="nav-categories"><svg viewBox="0 0 24 24">
              <path d="m20 12-8 8-8-8 8-8 8 8ZM12 10h.01" />
            </svg><span>Kategori</span><em>6</em></button><button class="nav-item nav-scan" type="button"
            data-nav="Scan QR" data-testid="nav-scan-qr"><svg viewBox="0 0 24 24">
              <path
                d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
            </svg><span>Scan QR</span></button>
        </div>
        <div class="nav-group">
          <p class="nav-label">PEMINJAMAN</p><button class="nav-item" type="button" data-nav="Pengajuan & Verifikasi"
            data-testid="nav-requests"><svg viewBox="0 0 24 24">
              <path d="M4 9h16v11H4zM7 9V6h10v3M9 13h6" />
            </svg><span>Pengajuan &amp;<br />Verifikasi</span><em>18</em></button><button class="nav-item" type="button"
            data-nav="Pengembalian" data-testid="nav-returns"><svg viewBox="0 0 24 24">
              <path d="M4 12a8 8 0 1 0 2.3-5.7M4 5v6h6" />
            </svg><span>Pengembalian</span></button><button class="nav-item" type="button" data-nav="Benda & Tarif"
            data-testid="nav-fines"><svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="8" />
              <path
                d="M12 7v10M15 9.5c-.7-.7-1.6-1-3-1-1.6 0-2.5.7-2.5 1.8 0 2.7 5.5 1 5.5 3.7 0 1.2-1 2-3 2-1.3 0-2.3-.3-3-.9" />
            </svg><span>Denda &amp; Tarif</span><em>41</em></button>
        </div>
        <div class="nav-group">
          <p class="nav-label">SISTEM</p><button class="nav-item" type="button" data-nav="Rekap & Laporan"
            data-testid="nav-reports"><svg viewBox="0 0 24 24">
              <path d="M4 20V9M10 20V4M16 20v-7M22 20H2" />
            </svg><span>Rekap &amp; Laporan</span></button>
          <!-- <button class="nav-item" type="button" data-nav="Pengguna & Peran" data-testid="nav-users"><svg
              viewBox="0 0 24 24">
              <circle cx="12" cy="8" r="3" />
              <path d="M5 20c.7-3.5 2.9-5.5 7-5.5s6.3 2 7 5.5" />
            </svg><span>Pengguna &amp; Peran</span><em>176</em></button> -->
        </div>
      </nav>
      <div class="sidebar-footer">
        <p><i></i> Laravel 11 · v1.4.2</p><span>Universitas Ruparupama</span><span>Gd. Rektorat Lt. 3, Bandung</span>
      </div>
    </aside>

    <main class="main-area">
      <header class="topbar" data-testid="dashboard-topbar">
        <button class="mobile-menu" id="mobileMenu" type="button" aria-label="Buka menu"><svg viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg></button>
        <div class="breadcrumb" data-testid="breadcrumb"><span>RUPARUPAMA</span><b>/</b><strong>DASHBOARD</strong></div>
        <label class="global-search" data-testid="global-search"><svg viewBox="0 0 24 24">
            <circle cx="10.8" cy="10.8" r="6.8" />
            <path d="m16 16 5 5" />
          </svg><input id="globalSearch" type="search" placeholder="Cari kode aset, nama, NIM..."
            aria-label="Cari kode aset, nama, NIM" /></label>
        <div class="topbar-actions"><label class="role-select"><span>PERAN</span><select id="roleSelect"
              aria-label="Pilih peran">
              <option>Admin BaaK</option>
              <option>Petugas Inventaris</option>
              <option>Pimpinan</option>
            </select></label>
          <div class="notification-wrap"><button class="icon-button notification-button" id="notificationButton"
              type="button" aria-label="Notifikasi" data-testid="notification-button"><svg viewBox="0 0 24 24">
                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
              </svg><i></i></button>
            <div class="notification-popover hidden" id="notificationPopover"><strong>Notifikasi</strong><span>18
                pengajuan menunggu verifikasi</span><span>3 aset perlu diperiksa</span></div>
          </div><button class="scan-top-button" id="scanTopButton" type="button" data-testid="scan-top-button"><svg
              viewBox="0 0 24 24">
              <path
                d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
            </svg> Scan QR</button>
          <!-- Wrapper profil dengan posisi relative agar menu dropdown menempel di bawahnya -->
          <div class="profile-dropdown-container" style="position: relative; display: inline-block;">

            <!-- Tombol Profil -->
            <button class="profile-button" id="profileButton" type="button" aria-label="Buka menu profil"
              data-testid="profile-button"
              style="cursor: pointer; display: flex; align-items: center; gap: 10px; background: transparent; border: none;">
              <span class="avatar">
                {{ collect(explode(' ', auth()->user()->name))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('') }}
              </span>
              <span
                style="display: flex; flex-direction: column; text-align: left; line-height: 1.2; justify-content: center; margin-top: 2px;">
                <strong
                  style="color: #0f172a; font-size: 0.95rem; font-weight: 600;">{{ auth()->user()->name }}</strong>
                <small
                  style="color: #64748b; font-size: 0.75rem; font-weight: 500; letter-spacing: 0.5px; margin-top: 3px;">{{ strtoupper(auth()->user()->role) }}</small>
              </span>
              <svg viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                <path d="m7 10 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg>
            </button>

            <!-- Menu Dropdown (Secara default disembunyikan dengan display: none) -->
            <div id="profileDropdownMenu"
              style="display: none; position: absolute; right: 0; top: 110%; background: #ffffff; min-width: 160px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px; overflow: hidden; z-index: 1000; padding: 6px 0;">

              <!-- Form Logout -->
              <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit"
                  style="width: 100%; text-align: left; background: none; border: none; padding: 10px 16px; color: #ef4444; font-size: 0.9rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 8px;"
                  onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='transparent'">
                  <!-- Ikon Logout Sederhana (SVG) -->
                  <svg viewBox="0 0 24 24"
                    style="width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2;">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                  </svg>
                  Keluar (Logout)
                </button>
              </form>

            </div>
          </div>
          <div class="profile-menu hidden" id="profileMenu">
            <strong>{{ collect(explode(' ', auth()->user()->name))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('') }}</strong><button
              type="button" id="profileSettings">Pengaturan akun</button><button type="button" id="profileLogout">Keluar
              demo</button>
          </div>
        </div>
      </header>

      <div class="page-content">
        <section class="page-heading" data-testid="dashboard-page-heading">
          <div>
            <p class="eyebrow">UNIVERSITAS RUPARUPAMA <span>·</span> BARANG MILIK KAMPUS</p>
            <div class="heading-row">
              <h1>Dashboard</h1><time datetime="2026-11-02" data-testid="dashboard-date">Senin, 2 Nov 2026</time>
            </div>
          </div>
          <div class="heading-actions"><label class="period-select"><select id="periodSelect"
                aria-label="Pilih periode">
                <option>Periode: Semester Ganjil 2026/2027</option>
                <option>Periode: Semester Genap 2025/2026</option>
                <option>Periode: Tahun 2026</option>
              </select></label><button class="secondary-button" id="exportButton" type="button"
              data-testid="export-report-button"><svg viewBox="0 0 24 24">
                <path d="M12 3v12M8 11l4 4 4-4M5 20h14" />
              </svg> Ekspor rekap</button><button class="primary-button" id="scanAssetButton" type="button"
              data-testid="scan-asset-button"><svg viewBox="0 0 24 24">
                <path
                  d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M7 12h10" />
              </svg> Pindai aset</button></div>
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
                <h2>Perlu tindak lanjut <span class="waiting-badge"><b>▣</b> 18 pengajuan menunggu verifikasi</span>
                </h2>
              </div><button class="text-button" id="allRequestsButton" type="button">Semua Pengajuan <svg
                  viewBox="0 0 24 24">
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
                    <td><button class="row-action verify-button" type="button"
                        data-name="Nadia Puspita">Verifikasi</button></td>
                  </tr>
                  <tr data-search="PNJ-2026-0230 bagus wirawan oscilloscope teknik elektro">
                    <td><code>PNJ-2026-0230</code></td>
                    <td><strong>Bagas Wirawan</strong><small>NIM 210448 · Teknik Elektro</small></td>
                    <td>Oscilloscope<br />×1</td>
                    <td>2 Nov</td>
                    <td><span class="status submitted"><i></i>Diajukan</span></td>
                    <td><button class="row-action verify-button" type="button"
                        data-name="Bagas Wirawan">Verifikasi</button></td>
                  </tr>
                  <tr data-search="PNJ-2026-0210 dwi aryo kamera mirrorless komputer">
                    <td><code>PNJ-2026-0210</code></td>
                    <td><strong>Dwi Aryo</strong><small>NIP 19870312 · Prodi Ilmu Komputer</small></td>
                    <td>Kamera<br />Mirrorless ×1</td>
                    <td>27 Okt</td>
                    <td><span class="status borrowed"><i></i>Dipinjam</span></td>
                    <td><button class="row-action remind-button" type="button" data-name="Dwi Aryo">Ingatkan</button>
                    </td>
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
            <div class="condition-bar"><i class="good" style="width:86.7%"></i><i class="light-damage"
                style="width:9.8%"></i><i class="heavy-damage" style="width:3.5%"></i></div>
            <div class="condition-legend"><span><i class="good"></i>Baik — 1.107</span><span><i
                  class="light-damage"></i>Rusak ringan — 126</span><span><i class="heavy-damage"></i>Rusak berat —
                51</span></div>
            <div class="category-list">
              <h3>ASET PER KATEGORI</h3>
              <div class="category-item"><span>Elektronika &amp; Laboratorium <b>342</b></span><i style="width:87%"></i>
              </div>
              <div class="category-item blue"><span>Informatika &amp; Jaringan <b>298</b></span><i
                  style="width:76%"></i></div>
              <div class="category-item gold"><span>Audio Visual <b>214</b></span><i style="width:55%"></i></div>
              <div class="category-item purple"><span>Furnitur <b>210</b></span><i style="width:54%"></i></div>
              <div class="category-item red"><span>Sports &amp; Outdoor <b>121</b></span><i style="width:31%"></i></div>
            </div>
          </aside>
        </div>

        <div class="lower-grid">
          <section class="panel due-panel" data-testid="due-panel">
            <div class="panel-header">
              <h2>Jatuh tempo &amp; terlambat</h2><button class="text-button" type="button"
                data-toast="Membuka daftar jatuh tempo">Lihat semua <svg viewBox="0 0 24 24">
                  <path d="m9 18 6-6-6-6" />
                </svg></button>
            </div>
            <div class="due-item"><span class="due-date today">02<span>NOV</span></span>
              <div><strong>12 pengembalian jatuh tempo hari ini</strong><small>Termasuk 4 aset laboratorium</small>
              </div><span class="due-count">12</span>
            </div>
            <div class="due-item"><span class="due-date late">31<span>OKT</span></span>
              <div><strong>7 pengembalian terlambat</strong><small>Estimasi denda Rp 425.000</small></div><span
                class="due-count red-count">7</span>
            </div>
          </section>
          <section class="panel activity-panel" data-testid="activity-panel">
            <div class="panel-header">
              <h2>Aktivitas inventaris</h2><span class="panel-total">Hari ini</span>
            </div>
            <div class="activity-item"><span class="activity-icon green"><svg viewBox="0 0 24 24">
                  <path d="M4 9h16v11H4zM7 9V6h10v3M9 13h6" />
                </svg></span>
              <div><strong>3 aset baru ditambahkan</strong><small>Oleh Admin · 09:42</small></div>
            </div>
            <div class="activity-item"><span class="activity-icon blue"><svg viewBox="0 0 24 24">
                  <path d="m5 12 4 4L19 6" />
                </svg></span>
              <div><strong>Pengembalian diverifikasi</strong><small>Proyektor Epson EB-X51 · 08:55</small></div>
            </div>
          </section>
        </div>
        <footer class="content-footer">Ruparupama Inventaris &amp; Aset <span>·</span> Data diperbarui 2 menit lalu
          <span>·</span> <button type="button" data-toast="Data dashboard sudah paling baru">Perbarui data</button>
        </footer>
      </div>
    </main>

    <div class="modal-backdrop hidden" id="scannerModal" role="presentation">
      <div class="scanner-modal" role="dialog" aria-modal="true" aria-labelledby="scannerTitle"><button
          class="modal-close" id="closeScanner" type="button" aria-label="Tutup pemindai"><svg viewBox="0 0 24 24">
            <path d="m6 6 12 12M18 6 6 18" />
          </svg></button>
        <div class="scanner-preview">
          <div class="scanner-corners"></div><span class="scanner-laser"></span><small>ARAHKAN KODE QR KE DALAM
            KOTAK</small>
        </div>
        <h2 id="scannerTitle">Pindai aset</h2>
        <p>Gunakan kamera perangkat untuk membuka detail aset secara cepat.</p><button class="primary-button"
          id="simulateScan" type="button">Simulasikan pemindaian</button>
      </div>
    </div>
    <!-- Elemen penampung alert di tengah atas -->
    <div id="toastContainer"
      style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: max-content; max-width: 90%;">
    </div>

    @if(session('success'))
      <script>
        window.addEventListener('DOMContentLoaded', function () {
          const container = document.getElementById('toastContainer');
          if (container) {
            const alertBox = document.createElement('div');
            alertBox.style.cssText = "background: #10b981; color: white; padding: 14px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); font-family: sans-serif; font-size: 0.95rem; font-weight: 500; margin-bottom: 10px; transition: opacity 0.5s ease; text-align: center;";
            alertBox.innerHTML = "✨ {{ session('success') }}";

            container.appendChild(alertBox);

            // Hilangkan otomatis setelah 4 detik
            setTimeout(() => {
              alertBox.style.opacity = '0';
              setTimeout(() => alertBox.remove(), 500);
            }, 4000);
          }
        });
      </script>
    @endif

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const profileButton = document.getElementById('profileButton');
        const dropdownMenu = document.getElementById('profileDropdownMenu');

        // Fungsi saat tombol profil / ikon SVG diklik
        profileButton.addEventListener('click', function (event) {
          event.stopPropagation(); // Mencegah klik langsung menutup event
          if (dropdownMenu.style.display === 'none' || dropdownMenu.style.display === '') {
            dropdownMenu.style.display = 'block';
          } else {
            dropdownMenu.style.display = 'none';
          }
        });

        // Menutup dropdown jika pengguna mengklik di luar area menu profil
        document.addEventListener('click', function (event) {
          if (!profileButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
            dropdownMenu.style.display = 'none';
          }
        });
      });
    </script>

  </div>
  <script src="lte/js/dashboard.js"></script>
</body>

</html>