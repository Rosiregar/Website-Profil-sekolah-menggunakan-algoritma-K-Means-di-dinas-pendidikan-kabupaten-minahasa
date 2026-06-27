<?php if (!isset($title)) { $title = 'Profil Siswa Minahasa'; } ?>
<!doctype html>
<html lang="id" class="light-style layout-menu-fixed" data-theme="theme-default" data-assets-path="<?= htmlspecialchars(base_url('../assets/')) ?>/" data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('../assets/vendor/fonts/boxicons.css') ?>">
    <link href="<?= base_url('../assets/vendor/css/core.css') ?>" rel="stylesheet">
    <link href="<?= base_url('../assets/vendor/css/theme-default.css') ?>" rel="stylesheet">
    <link href="<?= base_url('../assets/css/demo.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('../assets/vendor/libs/apex-charts/apex-charts.css') ?>">
    <link href="<?= base_url('../assets/css/style.css') ?>" rel="stylesheet">
    <script src="<?= base_url('../assets/vendor/js/helpers.js') ?>"></script>
    <script src="<?= base_url('../assets/js/config.js') ?>"></script>
  </head>
  <body>
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="<?= base_url('Dashboard/index') ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
              <i class="bx bx-pie-chart-alt-2 fs-3"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Minahasa</span>
          </a>
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
          </a>
        </div>
        <div class="menu-inner-shadow"></div>
        <ul class="menu-inner py-1">
          <li class="menu-item <?= is_active_menu('Dashboard') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('Dashboard/index') ?>"><i class="menu-icon tf-icons bx bx-home-circle me-2"></i><div>Dashboard</div></a></li>
          <li class="menu-item <?= is_active_menu('School') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('School/index') ?>"><i class="menu-icon tf-icons bx bx-table me-2"></i><div>Data Sekolah</div></a></li>
          <li class="menu-item <?= is_active_menu('Cluster') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('Cluster/index') ?>"><i class="menu-icon tf-icons bx bxl-angular me-2"></i><div>Analitik</div></a></li>
          <li class="menu-item <?= is_active_menu('Visualization') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('Visualization/index') ?>"><i class="menu-icon tf-icons bx bxl-jquery mb-2 me-2"></i><div>Visualisasi</div></a></li>
          <li class="menu-item <?= is_active_menu('Reports') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('Reports/index') ?>"><i class="menu-icon tf-icons bx bx-file me-2"></i><div>Laporan</div></a></li>
          <li class="menu-item <?= is_active_menu('Users') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('Users/index') ?>"><i class="menu-icon tf-icons bx bx-user me-2"></i><div>Pengguna</div></a></li>
          <li class="menu-item <?= is_active_menu('Home') ? 'active' : '' ?>"><a class="menu-link" href="<?= base_url('Home/index') ?>"><i class="menu-icon tf-icons bx bx-home me-2"></i><div>Landing</div></a></li>
        </ul>
      </aside>
      <div class="layout-page">
        <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="bx bx-menu bx-sm"></i>
            </a>
          </div>
          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <ul class="navbar-nav flex-row align-items-center ms-auto">
              <?php if (!empty($_SESSION['user'])): ?>
                <li class="nav-item">
                  <span class="text-muted small me-2">Halo, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                </li>
                <li class="nav-item">
                  <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('Auth/logout') ?>"><i class="bx bx-power-off me-1"></i>Keluar</a>
                </li>
              <?php else: ?>
                <li class="nav-item">
                  <a class="btn btn-sm btn-primary" href="<?= base_url('Auth/login') ?>">Masuk</a>
                </li>
              <?php endif; ?>
            </ul>
          </div>
        </nav>
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">


