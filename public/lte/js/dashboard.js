  function showToast(message, type) {
    if (!toastContainer) {
      toastContainer = document.createElement("div");
      toastContainer.className = "toast-container";
      toastContainer.id = "toastContainer";
      toastContainer.setAttribute("aria-live", "polite");
      document.body.appendChild(toastContainer);
    }
    var toast = document.createElement("div");}

        var n = 21, cells = "", seed = 0, i, x, y;
    for (i = 0; i < code.length; i++) seed = (seed * 31 + code.charCodeAt(i)) >>> 0;
    var origins = [[0, 0], [14, 0], [0, 14]];
    for (y = 0; y < n; y++) {
      for (x = 0; x < n; x++) {
        var on = null;
        origins.forEach(function (o) {
          var lx = x - o[0], ly = y - o[1];
          if (lx >= -1 && lx <= 7 && ly >= -1 && ly <= 7) {
            var inside = lx >= 0 && lx <= 6 && ly >= 0 && ly <= 6;
            on = inside && (lx === 0 || lx === 6 || ly === 0 || ly === 6 || (lx >= 2 && lx <= 4 && ly >= 2 && ly <= 4));
          }
        });
        if (on === null) {
          seed = (seed * 1103515245 + 12345) >>> 0;
          on = (seed >>> 16) % 2 === 0;
        }
        if (on) cells += '<rect x="' + x + '" y="' + y + '" width="1" height="1"/>';
      }
    }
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

  var toastContainer = document.getElementById("toastContainer");
  var sidebar = document.getElementById("sidebar");
  var scannerModal = document.getElementById("scannerModal");

  function bind(id, eventName, handler) {
    var element = document.getElementById(id);
    if (element) element.addEventListener(eventName, handler);
  }

  function byId(id) { return document.getElementById(id); }
  function openScanner() { if (scannerModal) scannerModal.classList.remove("hidden"); }
  function closeScanner() { if (scannerModal) scannerModal.classList.add("hidden"); }
      showToast("Menu " + button.getAttribute("data-nav") + " dipilih", "");
      if (sidebar) sidebar.classList.remove("open");
  bind("roleSelect", "change", function () { showToast("Peran diubah menjadi " + this.value, ""); });
  bind("periodSelect", "change", function () { showToast("Periode diperbarui: " + this.value.replace("Periode: ", ""), ""); });
  bind("mobileMenu", "click", function () { if (sidebar) sidebar.classList.toggle("open"); });
  bind("scanTopButton", "click", openScanner);
  bind("scanAssetButton", "click", openScanner);
  var scanNav = document.querySelector("[data-testid='nav-scan-qr']");
  if (scanNav) scanNav.addEventListener("click", openScanner);
  bind("closeScanner", "click", closeScanner);
  if (scannerModal) scannerModal.addEventListener("mousedown", function (event) { if (event.target === scannerModal) closeScanner(); });
  document.addEventListener("keydown", function (event) { if (event.key === "Escape") { closeScanner(); if (byId("notificationPopover")) byId("notificationPopover").classList.add("hidden"); if (byId("profileMenu")) byId("profileMenu").classList.add("hidden"); } });

  bind("simulateScan", "click", function () { closeScanner(); showToast("Aset AST-2026-0143 ditemukan", ""); });
  bind("notificationButton", "click", function (event) { event.stopPropagation(); if (byId("notificationPopover")) byId("notificationPopover").classList.toggle("hidden"); if (byId("profileMenu")) byId("profileMenu").classList.add("hidden"); });
  bind("profileButton", "click", function (event) { event.stopPropagation(); if (byId("profileMenu")) byId("profileMenu").classList.toggle("hidden"); if (byId("notificationPopover")) byId("notificationPopover").classList.add("hidden"); });
  document.addEventListener("click", function () { if (byId("notificationPopover")) byId("notificationPopover").classList.add("hidden"); if (byId("profileMenu")) byId("profileMenu").classList.add("hidden"); });
  bind("profileSettings", "click", function () { showToast("Pengaturan akun akan tersedia di Laravel", ""); });
  bind("profileLogout", "click", function () { showToast("Logout demo dipilih", ""); });

  bind("exportButton", "click", function () {
  document.querySelectorAll("[data-toast]").forEach(function (button) { button.addEventListener("click", function () { showToast(button.getAttribute("data-toast"), ""); }); });
  bind("allRequestsButton", "click", function () { showToast("Menampilkan seluruh pengajuan", ""); });
  bind("globalSearch", "input", function () {
    var query = this.value.toLowerCase().trim();
    var visible = 0;
    document.querySelectorAll("#requestTable tr").forEach(function (row) {
      var matches = !query || row.getAttribute("data-search").indexOf(query) !== -1;
      row.classList.toggle("hidden", !matches);
      if (matches) visible += 1;
    });
    if (byId("emptySearch")) byId("emptySearch").classList.toggle("hidden", visible !== 0);
  });
}());

(function () {
  "use strict";
  var categoryPage = document.getElementById("categoryPage");
  if (!categoryPage) return;

  var categories = [
    { id: 1, nama_kategori: "Elektronika & Laboratorium", deskripsi: "Mikroskop, oscilloscope, power supply, dan perangkat laboratorium lainnya.", created_at: "2026-01-08T09:20:00", updated_at: "2026-10-29T14:10:00" },
    { id: 2, nama_kategori: "Informatika & Jaringan", deskripsi: "PC, router, switch, server rak, dan perangkat jaringan kampus.", created_at: "2026-01-09T10:05:00", updated_at: "2026-10-27T11:42:00" },
    { id: 3, nama_kategori: "Audio Visual", deskripsi: "Proyektor, sound system, mixer, dan perlengkapan presentasi.", created_at: "2026-01-12T08:45:00", updated_at: "2026-10-31T15:20:00" },
    { id: 4, nama_kategori: "Furnitur", deskripsi: "Kursi lipat, meja, podium, lemari, dan perlengkapan ruang.", created_at: "2026-01-13T13:15:00", updated_at: "2026-10-24T09:12:00" },
    { id: 5, nama_kategori: "Sports & Outdoor", deskripsi: "Tenda peleton, sound horeg, kursi outdoor, dan perlengkapan kegiatan.", created_at: "2026-01-15T09:30:00", updated_at: "2026-10-19T10:05:00" },
    { id: 6, nama_kategori: "Transportasi", deskripsi: "Mobil operasional, motor picking, dan kendaraan pendukung kampus.", created_at: "2026-01-18T14:00:00", updated_at: "2026-10-15T16:30:00" }
  ];
  var selectedId = 3;
  var editingId = null;
  var list = document.getElementById("categoryList");
  var detail = document.getElementById("categoryDetail");
  var modal = document.getElementById("categoryModal");
  var form = document.getElementById("categoryForm");
  var nameInput = document.getElementById("categoryName");
  var descriptionInput = document.getElementById("categoryDescription");
  var nameError = document.getElementById("categoryNameError");

  function formatDate(value) {
    return new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short", year: "numeric" }).format(new Date(value));
  }
  function escapeHtml(value) {
    return String(value).replace(/[&<>'"]/g, function (character) { return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "'": "&#39;", '"': "&quot;" })[character]; });
  }
  function renderList() {
    var query = document.getElementById("categorySearch").value.toLowerCase().trim();
    var visible = categories.filter(function (category) { return !query || (category.nama_kategori + " " + category.deskripsi).toLowerCase().indexOf(query) !== -1; });
    document.getElementById("categoryCountLabel").textContent = categories.length + " kategori";
    list.innerHTML = visible.length ? visible.map(function (category) {
      var selected = category.id === selectedId ? " selected" : "";
      return '<button type="button" class="category-row' + selected + '" data-category-id="' + category.id + '"><span class="category-row-icon">' + category.nama_kategori.slice(0, 1) + '</span><span class="category-row-copy"><strong>' + escapeHtml(category.nama_kategori) + '</strong><small>' + escapeHtml(category.deskripsi) + '</small></span><span class="category-row-actions"><button type="button" class="mini-action edit-category" data-edit-id="' + category.id + '">Ubah</button><button type="button" class="mini-action delete-category" data-delete-id="' + category.id + '" aria-label="Hapus ' + escapeHtml(category.nama_kategori) + '">×</button></span></button>';
    }).join("") : '<div class="category-empty">Tidak ada kategori yang cocok dengan pencarian.</div>';
    list.querySelectorAll(".category-row").forEach(function (row) { row.addEventListener("click", function () { selectedId = Number(row.getAttribute("data-category-id")); renderList(); renderDetail(); }); });
    list.querySelectorAll(".edit-category").forEach(function (button) { button.addEventListener("click", function (event) { event.stopPropagation(); openCategoryModal(Number(button.getAttribute("data-edit-id"))); }); });
    list.querySelectorAll(".delete-category").forEach(function (button) { button.addEventListener("click", function (event) { event.stopPropagation(); deleteCategory(Number(button.getAttribute("data-delete-id"))); }); });
  }
  function renderDetail() {
    var category = categories.find(function (item) { return item.id === selectedId; });
    if (!category) { detail.innerHTML = '<div class="detail-empty"><span>◎</span><h2>Pilih kategori</h2><p>Pilih salah satu kategori di sebelah kiri untuk melihat detailnya.</p></div>'; return; }
    detail.innerHTML = '<div class="detail-heading"><span class="detail-code">KATEGORI #' + String(category.id).padStart(2, "0") + '</span><span class="group-badge">● Aktif</span></div><h2>' + escapeHtml(category.nama_kategori) + '</h2><p class="detail-description">' + escapeHtml(category.deskripsi || "Belum ada deskripsi untuk kategori ini.") + '</p><div class="detail-meta"><div><span>DIBUAT PADA</span><strong>' + formatDate(category.created_at) + '</strong></div><div><span>DIPERBARUI</span><strong>' + formatDate(category.updated_at) + '</strong></div></div><div class="delete-note"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v4M12 16h.01" /></svg><p>Kategori tidak dapat dihapus selama masih ada data aset yang merujuk. Pastikan semua aset sudah dipindahkan ke kategori lain terlebih dahulu.</p></div><div class="detail-actions"><button type="button" class="secondary-button detail-edit" data-testid="detail-edit-button">Ubah kategori</button><button type="button" class="danger-button detail-delete" data-testid="detail-delete-button">Hapus</button></div>';
    detail.querySelector(".detail-edit").addEventListener("click", function () { openCategoryModal(category.id); });
    detail.querySelector(".detail-delete").addEventListener("click", function () { deleteCategory(category.id); });
  }
  function openCategoryModal(id) {
    editingId = id || null;
    var category = id ? categories.find(function (item) { return item.id === id; }) : null;
    document.getElementById("categoryModalTitle").textContent = category ? "Ubah kategori" : "Tambah kategori";
    document.getElementById("categoryModalCopy").textContent = category ? "Perbarui nama dan deskripsi kategori aset." : "Tambahkan kategori baru untuk mengelompokkan aset kampus.";
    nameInput.value = category ? category.nama_kategori : "";
    descriptionInput.value = category ? category.deskripsi : "";
    nameError.textContent = "";
    nameInput.classList.remove("invalid");
    modal.classList.remove("hidden");
    window.setTimeout(function () { nameInput.focus(); }, 80);
  }
  function closeCategoryModal() { modal.classList.add("hidden"); }
  function deleteCategory(id) {
    var category = categories.find(function (item) { return item.id === id; });
    if (!category) return;
    if (!window.confirm('Hapus kategori "' + category.nama_kategori + '"? Pastikan tidak ada aset yang masih merujuk kategori ini.')) return;
    categories = categories.filter(function (item) { return item.id !== id; });
    selectedId = categories.length ? categories[0].id : null;
    renderList(); renderDetail(); showToast("Kategori berhasil dihapus", "");
  }
  document.getElementById("categorySearch").addEventListener("input", renderList);
  document.getElementById("addCategoryButton").addEventListener("click", function () { openCategoryModal(null); });
  document.getElementById("closeCategoryModal").addEventListener("click", closeCategoryModal);
  modal.addEventListener("mousedown", function (event) { if (event.target === modal) closeCategoryModal(); });
  document.getElementById("cancelCategoryButton").addEventListener("click", closeCategoryModal);
  form.addEventListener("submit", function (event) {
    event.preventDefault();
    var name = nameInput.value.trim();
    if (!name) { nameError.textContent = "Nama kategori wajib diisi."; nameInput.classList.add("invalid"); nameInput.focus(); return; }
    var description = descriptionInput.value.trim();
    if (editingId) { var target = categories.find(function (item) { return item.id === editingId; }); target.nama_kategori = name; target.deskripsi = description; target.updated_at = new Date().toISOString(); selectedId = target.id; showToast("Kategori berhasil diubah", ""); }
    else { var newCategory = { id: Date.now(), nama_kategori: name, deskripsi: description, created_at: new Date().toISOString(), updated_at: new Date().toISOString() }; categories.unshift(newCategory); selectedId = newCategory.id; showToast("Kategori berhasil ditambahkan", ""); }
    closeCategoryModal(); renderList(); renderDetail();

    
    
  });
    var page = document.getElementById("assetsPage");
  window.ruparupamaQr = qrSvg; // dipakai juga oleh halaman Ajukan Peminjaman
  if (!page) return;
  
  document.addEventListener("keydown", function (event) { if (event.key === "Escape") closeCategoryModal(); });
  renderList(); renderDetail();
  


  
}());
