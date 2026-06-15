<?php
require "config/database.php";
require "config/helpers.php";
cek_login();
$pageTitle = "Dashboard";
$title = "Dashboard ApotekCare";
$obat = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) total, COALESCE(SUM(stok),0) stok FROM obat"
    )
);
$pasien = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM pasien")
);
$resep = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM resep")
);
$trx = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(total),0) total FROM transaksi")
);
include "partials/header.php";
?>
<?php if ($_SESSION["role"] === "pasien"): ?>
<section class="hero" style="display: block;">
  <div class="hero-card" style="display: flex; flex-direction: column; gap: 24px; padding: 42px;">
    <h2 style="font-size: 38px; margin: 0;">Portal Layanan Pasien ApotekCare.</h2>
    <p style="font-size: 17px; max-width: 800px;">Selamat datang di Portal Pasien ApotekCare. Pantau riwayat resep, cek tagihan pembayaran, dan kelola riwayat konseling kesehatan Anda dengan mudah, aman, dan transparan.</p>
    <div class="actions" style="margin-top: 12px;">
      <a class="btn secondary" href="admin/laporan.php" style="padding: 14px 24px; font-size: 16px;">Riwayat Transaksi</a>
    </div>
  </div>
</section>
<section class="section card"><div class="section-title"><h2>Akses Cepat Pasien</h2></div><div class="grid">
<a class="card" href="apoteker/konseling.php"><h3>💬 Konseling</h3><p class="crumb">Lihat riwayat dan jadwal konseling Anda.</p></a>
<a class="card" href="kasir/pembayaran.php"><h3>💳 Pembayaran</h3><p class="crumb">Lihat rincian tagihan resep obat Anda.</p></a>
<a class="card" href="admin/laporan.php"><h3>📊 Riwayat</h3><p class="crumb">Pantau semua histori transaksi Anda.</p></a>
</div></section>

<?php else: ?>
<section class="hero" style="display: block;">
  <div class="hero-card" style="display: flex; flex-direction: column; gap: 24px; padding: 42px;">
    <h2 style="font-size: 38px; margin: 0;">Pelayanan Apotek Cepat, Rapi, dan Terkomputerisasi.</h2>
    <p style="font-size: 17px; max-width: 800px;">Selamat datang di Dashboard ApotekCare. Kami menyediakan layanan kesehatan terpadu dan real-time, mulai dari pendataan pasien, pengecekan ketersediaan stok obat, verifikasi resep yang akurat, hingga proses transaksi yang mudah demi kenyamanan Anda.</p>
    <div class="actions" style="margin-top: 12px;">
      <a class="btn secondary" href="admin/pasien.php" style="padding: 14px 24px; font-size: 16px;">+ Input Pasien</a>
      <a class="btn secondary" href="admin/laporan.php" style="padding: 14px 24px; font-size: 16px;">Lihat Laporan</a>
    </div>
  </div>
</section>
<section class="grid">
 <div class="stat"><span>Total Pasien</span><b><?= $pasien[
     "total"
 ] ?></b><small>Data pasien tersimpan</small></div>
 <div class="stat"><span>Jenis Obat</span><b><?= $obat[
     "total"
 ] ?></b><small>Total stok: <?= $obat["stok"] ?></small></div>
 <div class="stat"><span>Total Resep</span><b><?= $resep[
     "total"
 ] ?></b><small>Menunggu/verifikasi/selesai</small></div>
 <div class="stat"><span>Pendapatan</span><b><?= rupiah(
     $trx["total"]
 ) ?></b><small>Dari transaksi selesai</small></div>
</section>
<section class="section card"><div class="section-title"><h2>Menu Cepat</h2></div><div class="grid">
<a class="card" href="admin/obat.php"><h3>💊 Stok Obat</h3><p class="crumb">Tambah, cek harga, dan tanggal kadaluarsa.</p></a>
<a class="card" href="apoteker/verifikasi_resep.php"><h3>✅ Verifikasi</h3><p class="crumb">Validasi resep oleh apoteker.</p></a>
<a class="card" href="kasir/pembayaran.php"><h3>💳 Pembayaran</h3><p class="crumb">Hitung total dan cetak struk.</p></a>
<a class="card" href="admin/laporan.php"><h3>📊 Laporan</h3><p class="crumb">Rekap transaksi apotek.</p></a>
</div></section>
<?php endif; ?>
<?php include "partials/footer.php"; ?>
