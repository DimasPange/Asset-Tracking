(function () {
  "use strict";

  var profiles = {
    admin: { title: "Admin", email: "rakesh.arifianto@ruparupama.ac.id", password: "admin123", description: "Kelola master data, kategori, pengguna, dan verifikasi pengajuan." },
    petugas: { title: "Petugas", email: "woro.lanjar@ruparupama.ac.id", password: "petugas", description: "Kelola aset gudang, peminjaman, pengembalian, dan kondisi barang." },
    peminjam: { title: "Peminjam", email: "", password: "", description: "Ajukan peminjaman aset dan pantau riwayat penggunaan barang." }
  };
  var currentRole = "admin";
  var loginPage = document.getElementById("loginPage");
  var loginView = document.getElementById("loginView");
  var dashboardView = document.getElementById("dashboardView");
  var email = document.getElementById("email");
  var password = document.getElementById("password");
  var roleDescription = document.getElementById("roleDescription");
  var submitLogin = document.getElementById("submitLogin");
  var forgotModal = document.getElementById("forgotModal");
  // var toastContainer = document.getElementById("toastContainer");

  function icon(name) {
    if (name === "eye-off") return '<svg viewBox="0 0 24 24"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A9.7 9.7 0 0 1 12 5c6.1 0 9.5 7 9.5 7a16 16 0 0 1-3.2 3.9M6.2 6.2C3.9 8.1 2.5 12 2.5 12s3.4 6 9.5 6c1 0 1.9-.2 2.7-.5" /></svg>';
    return '<svg viewBox="0 0 24 24"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" /><circle cx="12" cy="12" r="2.5" /></svg>';
  }

  function showToast(message, type) {
    var toast = document.createElement("div");
    toast.className = "toast " + (type || "");
    toast.textContent = message;
    // toastContainer.appendChild(toast);
    window.setTimeout(function () { toast.remove(); }, 2800);
  }

  function fillRole(role, message) {
    var profile = profiles[role];
    currentRole = role;
    email.value = profile.email;
    password.value = profile.password;
    roleDescription.textContent = profile.description;
    document.querySelectorAll(".role-card").forEach(function (button) {
      var selected = button.getAttribute("data-role") === role;
      button.classList.toggle("selected", selected);
      button.setAttribute("aria-pressed", String(selected));
    });
    if (message) showToast(message, "info");
  }

  document.querySelectorAll(".role-card").forEach(function (button) {
    button.addEventListener("click", function () { fillRole(button.getAttribute("data-role"), "Credential demo " + profiles[button.getAttribute("data-role")].title + " dipilih"); });
  });
  document.querySelectorAll("[data-autofill]").forEach(function (button) {
    button.addEventListener("click", function () { var role = button.getAttribute("data-autofill"); fillRole(role); showToast("Credential " + profiles[role].title + " siap digunakan", ""); });
  });

  document.getElementById("togglePassword").addEventListener("click", function () {
    var visible = password.type === "text";
    password.type = visible ? "password" : "text";
    this.setAttribute("aria-label", visible ? "Tampilkan kata sandi" : "Sembunyikan kata sandi");
    document.getElementById("eyeIcon").outerHTML = visible ? icon("eye") : icon("eye-off");
  });

  document.getElementById("themeToggle").addEventListener("click", function () {
    var dark = loginPage.classList.toggle("theme-dark");
    document.getElementById("themeIcon").outerHTML = dark ? '<svg id="themeIcon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg>' : '<svg id="themeIcon" viewBox="0 0 24 24"><path d="M21 12.8A8.5 8.5 0 1 1 11.2 3 6.7 6.7 0 0 0 21 12.8Z" /></svg>';
  });

  // document.getElementById("loginForm").addEventListener("submit", function (event) {
  //   event.preventDefault();
  //   if (!email.value.trim() || !password.value.trim()) { showToast("Email dan kata sandi wajib diisi.", "error"); return; }
  //   submitLogin.disabled = true;
  //   submitLogin.innerHTML = '<span class="button-loader"></span><span>Memeriksa...</span>';
  //   window.setTimeout(function () {
  //     submitLogin.disabled = false;
  //     submitLogin.innerHTML = '<svg viewBox="0 0 24 24"><path d="M10 17 15 12 10 7M15 12H3M21 4v16" /></svg><span>Masuk</span>';
  //     document.getElementById("dashboardGreeting").textContent = "Selamat datang, " + profiles[currentRole].title + ".";
  //     document.getElementById("dashboardRole").textContent = profiles[currentRole].title;
  //     loginView.classList.add("hidden");
  //     dashboardView.classList.remove("hidden");
  //     showToast("Selamat datang kembali, " + profiles[currentRole].title + "!", "");
  //   }, 650);
  // });

  document.getElementById("forgotLink").addEventListener("click", function () { forgotModal.classList.remove("hidden"); document.getElementById("resetEmail").focus(); });
  document.getElementById("closeForgot").addEventListener("click", function () { forgotModal.classList.add("hidden"); });
  forgotModal.addEventListener("mousedown", function (event) { if (event.target === forgotModal) forgotModal.classList.add("hidden"); });
  document.getElementById("resetForm").addEventListener("submit", function (event) { event.preventDefault(); if (!document.getElementById("resetEmail").value.trim()) { showToast("Masukkan email akun Anda terlebih dahulu.", "error"); return; } forgotModal.classList.add("hidden"); showToast("Tautan reset demo dikirim ke email Anda", ""); });
  document.getElementById("logoutDemo").addEventListener("click", function () { dashboardView.classList.add("hidden"); loginView.classList.remove("hidden"); showToast("Anda kembali ke halaman login", "info"); });
  document.addEventListener("keydown", function (event) { if (event.key === "Escape") forgotModal.classList.add("hidden"); });
}());