<?php require "../config/database.php";
require "../config/helpers.php";
cek_login();
$pageTitle = "Input Data Pasien & Resep";
$title = "Data Pasien";
$msg = "";
if (isset($_POST["simpan_pasien"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $alamat = mysqli_real_escape_string($conn, $_POST["alamat"]);
    $alergi = mysqli_real_escape_string($conn, $_POST["alergi"]);
    $hp = mysqli_real_escape_string($conn, $_POST["hp"]);
    mysqli_query(
        $conn,
        "INSERT INTO pasien(nama,alamat,alergi,no_hp) VALUES('$nama','$alamat','$alergi','$hp')",
    );
    $msg = "Data pasien berhasil disimpan.";
}
if (isset($_POST["buat_resep"])) {
    $pid = (int) $_POST["pasien_id"];
    $cat = mysqli_real_escape_string($conn, $_POST["catatan"]);
    mysqli_query(
        $conn,
        "INSERT INTO resep(pasien_id,tanggal,catatan) VALUES($pid,CURDATE(),'$cat')",
    );
    $msg = "Resep berhasil dibuat dan menunggu verifikasi apoteker.";
}
$p = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id DESC");
$pasienList = mysqli_query($conn, "SELECT * FROM pasien ORDER BY nama ASC");
$resep = mysqli_query(
    $conn,
    "SELECT r.*,p.nama FROM resep r JOIN pasien p ON p.id=r.pasien_id ORDER BY r.id DESC",
);
include "../partials/header.php";
?>
<?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<section class="grid" style="grid-template-columns:1fr 1fr">
<div class="card"><h2>Tambah Pasien</h2><form method="post" class="form-grid"><div><label>Nama Pasien</label><input class="input" name="nama" required></div><div><label>No HP</label><input class="input" name="hp"></div><div><label>Alergi/Riwayat</label><input class="input" name="alergi" placeholder="Contoh: alergi amoxicillin"></div><div><label>Alamat</label><input class="input" name="alamat"></div><div class="full"><button class="btn" name="simpan_pasien">Simpan Pasien</button></div></form></div>
<div class="card"><h2>Buat Resep</h2><form method="post" class="form-grid"><div class="full"><label>Pilih Pasien</label><select name="pasien_id" required><?php while (
    $x = mysqli_fetch_assoc($pasienList)
): ?><option value="<?= $x["id"] ?>"><?= e($x["nama"]) ?> - alergi: <?= e(
     $x["alergi"] ?: "-",
 ) ?></option><?php endwhile; ?></select></div><div class="full"><label>Catatan Resep</label><textarea name="catatan" required placeholder="Contoh: Paracetamol 3x1 setelah makan, Vitamin C 1x1"></textarea></div><div class="full"><button class="btn" name="buat_resep">Kirim ke Apoteker</button></div></form></div>
</section>
<section class="section card"><h2>Daftar Resep</h2><div class="table-wrap"><table><tr><th>ID</th><th>Pasien</th><th>Tanggal</th><th>Catatan</th><th>Status</th></tr><?php while (
    $r = mysqli_fetch_assoc($resep)
): ?><tr><td>#<?= $r["id"] ?></td><td><?= e($r["nama"]) ?></td><td><?= e(
    $r["tanggal"],
) ?></td><td><?= e($r["catatan"]) ?></td><td><span class="badge <?= e(
    $r["status"],
) ?>"><?= e(
    $r["status"],
) ?></span></td></tr><?php endwhile; ?></table></div></section>
<section class="section card"><h2>Daftar Pasien</h2><div class="table-wrap"><table><tr><th>Nama</th><th>No HP</th><th>Alergi</th><th>Alamat</th></tr><?php
mysqli_data_seek($p, 0);
while ($x = mysqli_fetch_assoc($p)): ?><tr><td><b><?= e(
    $x["nama"],
) ?></b></td><td><?= e($x["no_hp"]) ?></td><td><?= e(
    $x["alergi"] ?: "-",
) ?></td><td><?= e($x["alamat"]) ?></td></tr><?php endwhile;
?></table></div></section>
<?php include "../partials/footer.php"; ?>
