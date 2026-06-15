<?php require "../config/database.php";
require "../config/helpers.php";
role(["apoteker", "pasien"]);
$pageTitle = "Konseling Pasien";
$title = "Konseling";
$msg = "";
if (isset($_GET["selesai"])) {
    mysqli_query(
        $conn,
        "UPDATE resep SET status='selesai' WHERE id=" . (int) $_GET["selesai"]
    );
    $msg = "Konseling selesai. Pasien diarahkan ke kasir.";
}
$q = mysqli_query(
    $conn,
    "SELECT r.id,p.nama,p.alergi,r.catatan,GROUP_CONCAT(CONCAT(o.nama_obat,' (',d.aturan_pakai,')') SEPARATOR ', ') obat FROM resep r JOIN pasien p ON p.id=r.pasien_id LEFT JOIN detail_resep d ON d.resep_id=r.id LEFT JOIN obat o ON o.id=d.obat_id WHERE r.status='disiapkan' GROUP BY r.id,p.nama,p.alergi,r.catatan"
);
include "../partials/header.php";
?>
<?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<section class="card"><div class="section-title"><h2>Daftar Konseling</h2></div><div class="table-wrap"><table><tr><th>Resep</th><th>Pasien</th><th>Alergi</th><th>Obat & Aturan</th><?php if ($_SESSION["role"] !== "pasien"): ?><th>Aksi</th><?php endif; ?></tr><?php while (
    $x = mysqli_fetch_assoc($q)
): ?><tr><td>#<?= $x["id"] ?></td><td><b><?= e($x["nama"]) ?></b><br><small><?= e($x["catatan"]) ?></small></td><td><?= e(
    $x["alergi"] ?: "-"
) ?></td><td><?= e(
    $x["obat"] ?: "-"
) ?></td><?php if ($_SESSION["role"] !== "pasien"): ?><td><a class="btn" onclick="return confirmAction('Tandai konseling selesai?')" href="?selesai=<?= $x[
    "id"
] ?>">Selesai Konseling</a></td><?php endif; ?></tr><?php endwhile; ?></table></div></section>
<section class="section card"><h2>Checklist Konseling</h2><div class="grid"><div class="pill">Cara minum obat</div><div class="pill">Waktu konsumsi</div><div class="pill">Efek samping</div><div class="pill">Alergi pasien</div></div></section>
<?php include "../partials/footer.php"; ?>
