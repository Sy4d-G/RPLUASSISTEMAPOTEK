<?php require "../config/database.php";
require "../config/helpers.php";
role(["kasir", "pasien"]);
$pageTitle = "Pembayaran & Cetak Struk";
$title = "Pembayaran";
$msg = "";
$struk = null;
if (isset($_POST["bayar"])) {
    $resep = (int) $_POST["resep"];
    $total = (int) $_POST["total"];
    $bayar = (int) $_POST["uang"];
    $metode = mysqli_real_escape_string($conn, $_POST["metode"]);
    $k = $bayar - $total;
    mysqli_query(
        $conn,
        "INSERT INTO transaksi(resep_id,total,bayar,kembalian,metode) VALUES($resep,$total,$bayar,$k,'$metode')"
    );
    $id = mysqli_insert_id($conn);
    $struk = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT t.*,p.nama FROM transaksi t JOIN resep r ON r.id=t.resep_id JOIN pasien p ON p.id=r.pasien_id WHERE t.id=$id"
        )
    );
    $msg = "Pembayaran berhasil diproses.";
}
$r = mysqli_query(
    $conn,
    "SELECT r.id,p.nama,COALESCE(SUM(d.jumlah*o.harga),0) total FROM resep r JOIN pasien p ON p.id=r.pasien_id LEFT JOIN detail_resep d ON d.resep_id=r.id LEFT JOIN obat o ON o.id=d.obat_id WHERE r.status='selesai' AND r.id NOT IN (SELECT resep_id FROM transaksi) GROUP BY r.id,p.nama"
);
include "../partials/header.php";
?>
<?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<section class="grid" style="grid-template-columns:1fr .75fr">
<div class="card no-print"><h2>Tagihan Resep Obat</h2>
<?php if ($_SESSION["role"] !== "pasien"): ?>
<form method="post" class="form-grid"><div class="full"><label>Resep Selesai Konseling</label><select id="resepSelect" name="resep" required><?php while (
    $x = mysqli_fetch_assoc($r)
): ?><option data-total="<?= $x["total"] ?>" value="<?= $x[
    "id"
] ?>">Resep #<?= $x["id"] ?> - <?= e($x["nama"]) ?> - <?= rupiah(
     $x["total"]
 ) ?></option><?php endwhile; ?></select></div><div><label>Total</label><input class="input" id="total" name="total" type="number" readonly></div><div><label>Uang Bayar</label><input class="input" name="uang" type="number" min="0" required></div><div><label>Metode</label><select name="metode"><option>Tunai</option><option>Transfer</option><option>E-Wallet</option><option>BPJS</option></select></div><div style="align-self:end"><button class="btn" name="bayar">Proses Bayar</button></div></form>
<?php else: ?>
  <div class="alert" style="background:#e0f7fa;border-color:#b2ebf2;color:#00838f; margin-top:20px;">
    Anda memiliki <strong><?= mysqli_num_rows($r) ?></strong> resep yang menunggu pembayaran. <br><br>
    Silakan menuju meja kasir terdekat atau lakukan pembayaran via Transfer/E-Wallet pada layanan mandiri di ApotekCare untuk mendapatkan struk resmi.
  </div>
<?php endif; ?>
</div>
<div class="card print-area"><h2>Preview Struk</h2><?php if (
    $struk
): ?><div class="receipt"><h3>APOTEKCARE</h3><p>Tanggal: <?= e(
    $struk["tanggal"]
) ?><br>Pasien: <?= e($struk["nama"]) ?><br>Resep: #<?= $struk[
    "resep_id"
] ?></p><hr><p>Total: <b><?= rupiah(
    $struk["total"]
) ?></b><br>Bayar: <?= rupiah($struk["bayar"]) ?><br>Kembalian: <?= rupiah(
    $struk["kembalian"]
) ?><br>Metode: <?= e(
    $struk["metode"]
) ?></p><hr><p style="text-align:center">Terima kasih. Semoga lekas sehat.</p></div><br><button class="btn no-print" onclick="window.print()">Cetak Struk</button><?php else: ?><p class="crumb">Struk akan muncul setelah pembayaran berhasil.</p><?php endif; ?></div>
</section>
<?php include "../partials/footer.php"; ?>
