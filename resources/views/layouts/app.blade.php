<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Dashboard Ruparupama Inventaris & Aset" />
    <title>@yield('title', 'Dashboard') · Ruparupama Inventaris &amp; Aset</title>
    <link rel="stylesheet" href="{{ asset('lte/css/dashboard.css') }}">
    @stack('styles')
</head>

<body>
    <div class="dashboard-app" id="dashboardApp">
        @include('layouts.partials.sidebar')

        <main class="main-area">
            @include('layouts.partials.header')

            <div class="page-content">
                @yield('content')
            </div>

            @include('layouts.partials.footer')
        </main>

        <div class="modal-backdrop hidden" id="scannerModal" role="presentation">
            <div class="scanner-modal" role="dialog" aria-modal="true" aria-labelledby="scannerTitle">
                <button class="modal-close" id="closeScanner" type="button" aria-label="Tutup pemindai">
                    <svg viewBox="0 0 24 24">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
                <div class="scanner-preview">
                    <div class="scanner-corners"></div>
                    <span class="scanner-laser"></span>
                    <small>ARAHKAN KODE QR KE DALAM KOTAK</small>
                </div>
                <h2 id="scannerTitle">Pindai aset</h2>
                <p>Gunakan kamera perangkat untuk membuka detail aset secara cepat.</p>
                <button class="primary-button" id="simulateScan" type="button">Simulasikan pemindaian</button>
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

                if (profileButton && dropdownMenu) {
                    profileButton.addEventListener('click', function (event) {
                        event.stopPropagation();
                        if (dropdownMenu.style.display === 'none' || dropdownMenu.style.display === '') {
                            dropdownMenu.style.display = 'block';
                        } else {
                            dropdownMenu.style.display = 'none';
                        }
                    });

                    document.addEventListener('click', function (event) {
                        if (!profileButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                            dropdownMenu.style.display = 'none';
                        }
                    });
                }
            });
        </script>
    </div>

    <script src="{{ asset('lte/js/dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>