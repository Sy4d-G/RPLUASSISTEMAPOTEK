<?php require "../config/database.php";
require "../config/helpers.php";
role("apoteker");
$pageTitle = "Verifikasi Resep";
$title = "Verifikasi Resep";
$msg = "";
if (isset($_GET["valid"])) {
    mysqli_query(
        $conn,
        "UPDATE resep SET status='valid' WHERE id=" . (int) $_GET["valid"],
    );
    $msg = "Resep dinyatakan valid.";
}
if (isset($_GET["tolak"])) {
    mysqli_query(
        $conn,
        "UPDATE resep SET status='ditolak' WHERE id=" . (int) $_GET["tolak"],
    );
    $msg = "Resep ditolak.";
}
$q = mysqli_query(
    $conn,
    "SELECT r.*,p.nama,p.alergi,p.no_hp FROM resep r JOIN pasien p ON p.id=r.pasien_id WHERE r.status='menunggu' ORDER BY r.id ASC",
);
include "../partials/header.php";
?>
<?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<section class="card"><div class="section-title"><h2>Menunggu Verifikasi</h2><span class="pill">Cek keaslian, dosis, dan interaksi obat</span></div><div class="table-wrap"><table><tr><th>ID</th><th>Pasien</th><th>Alergi</th><th>Resep</th><th>Aksi</th></tr><?php while (
    $r = mysqli_fetch_assoc($q)
): ?><tr><td>#<?= $r["id"] ?></td><td><b><?= e(
    $r["nama"],
) ?></b><br><small><?= e($r["no_hp"]) ?></small></td><td><?= e(
    $r["alergi"] ?: "-",
) ?></td><td><?= e(
    $r["catatan"],
) ?></td><td><div class="actions"><a class="btn" onclick="return confirmAction('Validasi resep ini?')" href="?valid=<?= $r[
    "id"
] ?>">Valid</a><a class="btn danger" onclick="return confirmAction('Tolak resep ini?')" href="?tolak=<?= $r[
    "id"
] ?>">Tolak</a></div></td></tr><?php endwhile; ?></table></div></section>
<?php include "../partials/footer.php"; ?>
