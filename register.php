
<?php
// Memulai session
session_start();
error_reporting(0);

// Menghubungkan database
require_once 'config.php';
$db = new Database();

$error = '';
$sukses = '';

// Memproses pendaftaran akun
if (isset($_POST['daftar'])) {

    // Mengambil data dari form
    $tuser = trim($_POST['tuser'] ?? '');
    $tpass = $_POST['tpass'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    // Memeriksa kelengkapan data
    if ($tuser == '' || $tpass == '' || $konfirmasi == '') {
        $error = 'Semua kolom wajib diisi!';

    // Memeriksa panjang password
    } elseif (strlen($tpass) < 6) {
        $error = 'Password minimal 6 karakter!';

    // Memeriksa kesamaan password
    } elseif ($tpass != $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok!';

    } else {

        // Memeriksa username di database
        $cek = $db->countWhere("users", [
            'user' => $tuser
        ]);

        if ($cek > 0) {
            $error = 'Username sudah digunakan!';

        } else {

            // Menyimpan akun baru sebagai mahasiswa
            $simpan = $db->insert("users", [
                'user' => $tuser,
                'pass' => md5($tpass),
                'role' => 'mahasiswa'
            ]);

            // Memeriksa hasil pendaftaran
            if ($simpan) {
                $sukses = 'Akun berhasil dibuat! Silakan login.';
            } else {
                $error = 'Akun gagal dibuat. Silakan coba lagi.';
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Classy | Login Page</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Classy | Login Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
  </head>

 <!--begin::Body-->
  <body class="login-page bg-body-secondary">

    <main class="login-box">

      <!-- /.login-logo -->
      <div class="card">

        <div class="card-body login-card-body">

          <!-- Logo CLASSY -->
          <h1 class="login-logo">
            <a href="./index.php"><b>CLASSY</b></a>
          </h1>

          <!-- Tulisan Register -->
          <p class="login-box-msg">
            Join CLASSY!! Your academic bestie is here.
            Yuk, bikin kehidupan kuliahmu lebih teratur!
          </p>

          <!-- Pesan Error -->
          <?php if ($error != ''): ?>
            <div class="alert alert-danger">
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <!-- Pesan Sukses -->
          <?php if ($sukses != ''): ?>
            <div class="alert alert-success">
              <?= htmlspecialchars($sukses) ?>
              <br>
              <a href="index.php">Login sekarang</a>
            </div>
          <?php endif; ?>

          <!-- Form Register -->
          <form action="" method="post">

            <!-- Input Username -->
            <label class="visually-hidden" for="registerUsername">
              Username
            </label>

            <div class="input-group mb-3">
              <input
                id="registerUsername"
                type="text"
                name="tuser"
                class="form-control"
                placeholder="Buat Username"
                required
              />
              <div class="input-group-text">
                <span class="bi bi-people"></span>
              </div>
            </div>

            <!-- Input Password -->
            <label class="visually-hidden" for="registerPassword">
              Password
            </label>

            <div class="input-group mb-3">
              <input
                id="registerPassword"
                type="password"
                class="form-control"
                placeholder="Buat Password"
                name="tpass"
                minlength="6"
                required
              />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>

            <!-- Konfirmasi Password -->
            <label class="visually-hidden" for="registerKonfirmasi">
              Konfirmasi Password
            </label>

            <div class="input-group mb-3">
              <input
                id="registerKonfirmasi"
                type="password"
                class="form-control"
                placeholder="Konfirmasi Password"
                name="konfirmasi"
                minlength="6"
                required
              />
              <div class="input-group-text">
                <span class="bi bi-shield-lock-fill"></span>
              </div>
            </div>

            <!-- Tombol Daftar -->
            <div class="d-grid">
              <button type="submit" name="daftar" class="btn btn-primary w-100">
                Daftar Sekarang
              </button>
            </div>

            <!-- Link Kembali Login -->
            <div class="text-center mt-3">
              <p class="mb-1">Kalo udah punya akun langsung login aja</p>

              <a href="index.php" class="text-primary fw-bold">
                Login kuy!
              </a>
            </div>

          </form>

          <div class="social-auth-links text-center mb-3 d-grid gap-2">
          </div>

        </div>
      </div>
    </main>

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->

    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <script src="./assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };

      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!--end::Color Mode Toggle-->

    <!--end::Script-->

  </body>
  <!--end::Body-->
</html>