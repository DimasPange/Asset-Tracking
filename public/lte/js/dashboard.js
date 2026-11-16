(function () {
  "use strict";

  var toastContainer = document.getElementById("toastContainer");
  var sidebar = document.getElementById("sidebar");
  var scannerModal = document.getElementById("scannerModal");

  function showToast(message, type) {
    var toast = document.createElement("div");
    toast.className = "toast " + (type || "");
    toast.textContent = message;
    toastContainer.appendChild(toast);
    window.setTimeout(function () { toast.remove(); }, 2800);
  }

  function openScanner() { scannerModal.classList.remove("hidden"); }
  function closeScanner() { scannerModal.classList.add("hidden"); }

  document.querySelectorAll("[data-nav]").forEach(function (button) {
    button.addEventListener("click", function () {
      document.querySelectorAll(".nav-item").forEach(function (item) { item.classList.remove("active"); });
      button.classList.add("active");
      showToast("Menu " + button.getAttribute("data-nav") + " dipilih", "");
      sidebar.classList.remove("open");
    });
  });

  document.getElementById("roleSelect").addEventListener("change", function () { showToast("Peran diubah menjadi " + this.value, ""); });
  document.getElementById("periodSelect").addEventListener("change", function () { showToast("Periode diperbarui: " + this.value.replace("Periode: ", ""), ""); });
  document.getElementById("mobileMenu").addEventListener("click", function () { sidebar.classList.toggle("open"); });
  document.getElementById("scanTopButton").addEventListener("click", openScanner);
  document.getElementById("scanAssetButton").addEventListener("click", openScanner);
  document.querySelector("[data-testid='nav-scan-qr']").addEventListener("click", openScanner);
  document.getElementById("closeScanner").addEventListener("click", closeScanner);
  scannerModal.addEventListener("mousedown", function (event) { if (event.target === scannerModal) closeScanner(); });
  document.addEventListener("keydown", function (event) { if (event.key === "Escape") { closeScanner(); document.getElementById("notificationPopover").classList.add("hidden"); document.getElementById("profileMenu").classList.add("hidden"); } });

  document.getElementById("simulateScan").addEventListener("click", function () { closeScanner(); showToast("Aset AST-2026-0143 ditemukan", ""); });
  document.getElementById("notificationButton").addEventListener("click", function (event) { event.stopPropagation(); document.getElementById("notificationPopover").classList.toggle("hidden"); document.getElementById("profileMenu").classList.add("hidden"); });
  document.getElementById("profileButton").addEventListener("click", function (event) { event.stopPropagation(); document.getElementById("profileMenu").classList.toggle("hidden"); document.getElementById("notificationPopover").classList.add("hidden"); });
  document.addEventListener("click", function () { document.getElementById("notificationPopover").classList.add("hidden"); document.getElementById("profileMenu").classList.add("hidden"); });
  document.getElementById("profileSettings").addEventListener("click", function () { showToast("Pengaturan akun akan tersedia di Laravel", ""); });
  document.getElementById("profileLogout").addEventListener("click", function () { showToast("Logout demo dipilih", ""); });

  document.getElementById("exportButton").addEventListener("click", function () {
    var csv = "Kode Pinjam,Peminjam,Aset,Tanggal,Status\nPNJ-2026-0231,Nadia Puspita,Mikroskop Binokuler,2 Nov,Diajukan\nPNJ-2026-0230,Bagas Wirawan,Oscilloscope,2 Nov,Diajukan\nPNJ-2026-0210,Dwi Aryo,Kamera Mirrorless,27 Okt,Dipinjam";
    var link = document.createElement("a");
    link.href = URL.createObjectURL(new Blob([csv], { type: "text/csv;charset=utf-8" }));
    link.download = "rekap-peminjaman-ruparupama.csv";
    link.click();
    URL.revokeObjectURL(link.href);
    showToast("Rekap berhasil diekspor", "");
  });

  document.querySelectorAll("[data-toast]").forEach(function (button) { button.addEventListener("click", function () { showToast(button.getAttribute("data-toast"), ""); }); });
  document.getElementById("allRequestsButton").addEventListener("click", function () { showToast("Menampilkan seluruh pengajuan", ""); });

  document.querySelectorAll(".verify-button").forEach(function (button) {
    button.addEventListener("click", function () {
      var row = button.closest("tr");
      var status = row.querySelector(".status");
      status.className = "status verified";
      status.innerHTML = "<i></i>Terverifikasi";
      button.disabled = true;
      button.textContent = "Selesai";
      button.style.background = "#e8f7f2";
      button.style.color = "#16816e";
      showToast("Pengajuan " + button.getAttribute("data-name") + " diverifikasi", "");
    });
  });
  document.querySelectorAll(".remind-button").forEach(function (button) { button.addEventListener("click", function () { showToast("Pengingat dikirim ke " + button.getAttribute("data-name"), ""); }); });

  document.getElementById("globalSearch").addEventListener("input", function () {
    var query = this.value.toLowerCase().trim();
    var visible = 0;
    document.querySelectorAll("#requestTable tr").forEach(function (row) {
      var matches = !query || row.getAttribute("data-search").indexOf(query) !== -1;
      row.classList.toggle("hidden", !matches);
      if (matches) visible += 1;
    });
    document.getElementById("emptySearch").classList.toggle("hidden", visible !== 0);
  });
}());