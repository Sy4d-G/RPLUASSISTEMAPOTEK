<?php require "../config/database.php";
require "../config/helpers.php";
cek_login();
$pageTitle = "Kelola & Cek Stok Obat";
$title = "Stok Obat";
$msg = "";
if (isset($_POST["simpan"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $kat = mysqli_real_escape_string($conn, $_POST["kategori"]);
    $stok = (int) $_POST["stok"];
    $harga = (int) $_POST["harga"];
    $kad = mysqli_real_escape_string($conn, $_POST["kadaluarsa"]);
    mysqli_query(
        $conn,
        "INSERT INTO obat(nama_obat,kategori,stok,harga,kadaluarsa) VALUES('$nama','$kat',$stok,$harga,'$kad')",
    );
    $msg = "Obat berhasil ditambahkan.";
}
if (isset($_GET["hapus"])) {
    mysqli_query($conn, "DELETE FROM obat WHERE id=" . (int) $_GET["hapus"]);
    $msg = "Data obat dihapus.";
}
$data = mysqli_query(
    $conn,
    "SELECT * FROM obat ORDER BY stok ASC,nama_obat ASC",
);
include "../partials/header.php";
?>
<?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<section class="card"><div class="section-title"><h2>Tambah Obat</h2><span class="pill">Cek stok sesuai UML</span></div><form method="post" class="form-grid"><div><label>Nama Obat</label><input class="input" name="nama" required placeholder="Paracetamol"></div><div><label>Kategori</label><select name="kategori"><option>Bebas</option><option>Bebas Terbatas</option><option>Keras</option><option>Racikan</option><option>Suplemen</option></select></div><div><label>Stok</label><input class="input" type="number" name="stok" min="0" required></div><div><label>Harga</label><input class="input" type="number" name="harga" min="0" required></div><div><label>Kadaluarsa</label><input class="input" type="date" name="kadaluarsa" required></div><div style="align-self:end"><button class="btn" name="simpan">Simpan Obat</button></div></form></section>
<section class="section card"><div class="section-title"><h2>Daftar Obat</h2><button class="btn secondary" onclick="window.print()">Print</button></div><div class="table-wrap"><table><tr><th>Obat</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Kadaluarsa</th><th>Aksi</th></tr><?php while (
    $o = mysqli_fetch_assoc($data)
): ?><tr><td><b><?= e($o["nama_obat"]) ?></b></td><td><?= e(
    $o["kategori"],
) ?></td><td><span class="badge <?= $o["stok"] < 10
    ? "ditolak"
    : "valid" ?>"><?= $o["stok"] ?></span></td><td><?= rupiah(
    $o["harga"],
) ?></td><td><?= e(
    $o["kadaluarsa"],
) ?></td><td><a class="pill" onclick="return confirmAction('Hapus obat ini?')" href="?hapus=<?= $o[
    "id"
] ?>">Hapus</a></td></tr><?php endwhile; ?></table></div></section>
<?php include "../partials/footer.php"; ?>
