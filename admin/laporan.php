<?php require "../config/database.php";
require "../config/helpers.php";
cek_login();
$pageTitle = $_SESSION["role"] === "pasien" ? "Riwayat Transaksi Anda" : "Laporan Transaksi Apotek";
$title = "Laporan";
$q = mysqli_query(
    $conn,
    "SELECT t.*,p.nama FROM transaksi t JOIN resep r ON r.id=t.resep_id JOIN pasien p ON p.id=r.pasien_id ORDER BY t.tanggal DESC"
);
$total = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) jumlah, COALESCE(SUM(total),0) omzet FROM transaksi"
    )
);
include "../partials/header.php";
?>
<section class="grid">
  <?php if ($_SESSION["role"] !== "pasien"): ?>
  <div class="stat"><span>Total Transaksi</span><b><?= $total["jumlah"] ?></b></div>
  <div class="stat"><span>Total Omzet</span><b><?= rupiah($total["omzet"]) ?></b></div>
  <?php else: ?>
  <div class="stat"><span>Status Pembayaran</span><b>Selesai</b><small>Tagihan Anda Lunas</small></div>
  <div class="stat"><span>Pemberitahuan</span><b>Aman</b><small>Tidak ada resep tertunda</small></div>
  <?php endif; ?>
</section>
<section class="section card print-area"><div class="section-title"><h2>Rekap Transaksi</h2><button class="btn no-print" onclick="window.print()">Cetak Laporan</button></div><div class="table-wrap"><table><tr><th>Tanggal</th><th>Pasien</th><th>Total</th><th>Bayar</th><th>Kembalian</th><th>Metode</th></tr><?php while (
    $x = mysqli_fetch_assoc($q)
): ?><tr><td><?= e($x["tanggal"]) ?></td><td><b><?= e(
    $x["nama"]
) ?></b></td><td><?= rupiah($x["total"]) ?></td><td><?= rupiah(
    $x["bayar"]
) ?></td><td><?= rupiah($x["kembalian"]) ?></td><td><?= e(
    $x["metode"]
) ?></td></tr><?php endwhile; ?></table></div></section>
<?php include "../partials/footer.php"; ?>
