<?php require_once __DIR__ . "/../config/helpers.php";
cek_login();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? "Sistem Pelayanan Apotek") ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-icon">✚</div>
      <div><strong>ApotekCare</strong></div>
    </div>
    <nav class="nav">
      <a class="<?= active("index.php") ?>" href="<?= base_url(
    "index.php",
) ?>">🏠 Dashboard</a>
      <?php if ($_SESSION["role"] !== "pasien"): ?>
      <a class="<?= active("pasien.php") ?>" href="<?= base_url(
    "admin/pasien.php",
) ?>">🧑‍⚕️ Data Pasien & Resep</a>
      <a class="<?= active("obat.php") ?>" href="<?= base_url(
    "admin/obat.php",
) ?>">💊 Stok Obat</a>
      <a class="<?= active("verifikasi_resep.php") ?>" href="<?= base_url(
    "apoteker/verifikasi_resep.php",
) ?>">✅ Verifikasi Resep</a>
      <a class="<?= active("siapkan_obat.php") ?>" href="<?= base_url(
    "asisten/siapkan_obat.php",
) ?>">🧪 Siapkan Obat</a>
      <?php endif; ?>
      <a class="<?= active("konseling.php") ?>" href="<?= base_url(
    "apoteker/konseling.php",
) ?>">💬 Konseling</a>
      <a class="<?= active("pembayaran.php") ?>" href="<?= base_url(
    "kasir/pembayaran.php",
) ?>">💳 Pembayaran</a>
      <a class="<?= active("laporan.php") ?>" href="<?= base_url(
    "admin/laporan.php",
) ?>">📊 Laporan</a>
    </nav>
    <div class="sidebar-card">
      <span>Login sebagai</span>
      <b><?= e($_SESSION["nama"]) ?></b>
      <small><?= strtoupper(e($_SESSION["role"])) ?></small>
    </div>
  </aside>
  <main class="main">
    <header class="topbar">
      <button class="menu-btn" onclick="document.body.classList.toggle('show-sidebar')">☰</button>
      <div>
        <p class="crumb">Sistem Informasi Manajemen Apotek</p>
        <h1><?= e($pageTitle ?? "Dashboard") ?></h1>
      </div>
      <a class="logout" href="<?= base_url("auth/logout.php") ?>">Logout</a>
    </header>
