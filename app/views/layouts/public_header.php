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
    <link rel="stylesheet" href="<?= base_url('../assets/vendor/fonts/boxicons.css') ?>">
    <link href="<?= base_url('../assets/vendor/css/core.css') ?>" rel="stylesheet">
    <link href="<?= base_url('../assets/vendor/css/theme-default.css') ?>" rel="stylesheet">
    <link href="<?= base_url('../assets/css/demo.css') ?>" rel="stylesheet">
    <link href="<?= base_url('../assets/css/style.css') ?>" rel="stylesheet">
    <script src="<?= base_url('../assets/vendor/js/helpers.js') ?>"></script>
    <script src="<?= base_url('../assets/js/config.js') ?>"></script>
  </head>
  <body>
    <nav class="navbar navbar-light bg-white border-bottom">
      <div class="container d-flex justify-content-between">
        <a class="navbar-brand fw-semibold" href="<?= base_url('Home/index') ?>">Minahasa Profil Siswa</a>
        <div>
          <a class="btn btn-outline-primary btn-sm" href="<?= base_url('Auth/login') ?>">Masuk</a>
        </div>
      </div>
    </nav>
    <main>
      <div class="container py-5">


