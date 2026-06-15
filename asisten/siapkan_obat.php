<?php require "../config/database.php";
require "../config/helpers.php";
role("asisten");
$pageTitle = "Menyiapkan Obat";
$title = "Siapkan Obat";
$msg = "";
if (isset($_POST["tambah"])) {
    $resep = (int) $_POST["resep"];
    $obat_arr = $_POST["obat"];
    $jumlah_arr = $_POST["jumlah"];
    $aturan_arr = $_POST["aturan"];

    if (is_array($obat_arr)) {
        for ($i = 0; $i < count($obat_arr); $i++) {
            $obat = (int) $obat_arr[$i];
            $jumlah = (int) $jumlah_arr[$i];
            $aturan = mysqli_real_escape_string($conn, $aturan_arr[$i]);
            
            if ($obat > 0 && $jumlah > 0) {
                mysqli_query(
                    $conn,
                    "INSERT INTO detail_resep(resep_id,obat_id,jumlah,aturan_pakai) VALUES($resep,$obat,$jumlah,'$aturan')",
                );
                mysqli_query(
                    $conn,
                    "UPDATE obat SET stok=GREATEST(stok-$jumlah,0) WHERE id=$obat",
                );
            }
        }
    }
    mysqli_query($conn, "UPDATE resep SET status='disiapkan' WHERE id=$resep");
    $msg = "Semua obat berhasil disiapkan dan stok diperbarui.";
}
$r = mysqli_query(
    $conn,
    "SELECT r.id,p.nama,r.catatan FROM resep r JOIN pasien p ON p.id=r.pasien_id WHERE r.status='valid'",
);
$o = mysqli_query($conn, "SELECT * FROM obat WHERE stok>0 ORDER BY nama_obat");
$obat_options = "";
while ($x = mysqli_fetch_assoc($o)) {
    $obat_options .= '<option value="'.$x["id"].'">'.e($x["nama_obat"]).' - stok '.$x["stok"].' - '.rupiah($x["harga"]).'</option>';
}
$detail = mysqli_query(
    $conn,
    "SELECT d.*,r.id resep_id,p.nama,o.nama_obat,o.harga FROM detail_resep d JOIN resep r ON r.id=d.resep_id JOIN pasien p ON p.id=r.pasien_id JOIN obat o ON o.id=d.obat_id ORDER BY d.id DESC LIMIT 20",
);
include "../partials/header.php";
?>
<?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<section class="card">
  <h2>Form Penyiapan Obat</h2>
  <form method="post" class="form-grid">
    <div class="full">
      <label style="display: block; margin-bottom: 8px;">Resep Valid</label>
      <select class="input" name="resep" required style="width: 100%;">
        <?php while ($x = mysqli_fetch_assoc($r)): ?>
        <option value="<?= $x["id"] ?>">Resep #<?= $x["id"] ?> - <?= e($x["nama"]) ?> | <?= e($x["catatan"]) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    
    <div class="full" id="obat-container" style="display: flex; flex-direction: column; gap: 16px;">
        <div class="obat-row" style="display: flex; gap: 16px; align-items: flex-end; background: #f9fbfc; padding: 16px; border-radius: 8px; border: 1px solid var(--line);">
            <div style="flex: 2;">
                <label style="display: block; margin-bottom: 8px;">Obat</label>
                <select class="input" name="obat[]" required style="width: 100%;">
                    <?= $obat_options ?>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px;">Jumlah</label>
                <input class="input" name="jumlah[]" type="number" min="1" required style="width: 100%;">
            </div>
            <div style="flex: 2;">
                <label style="display: block; margin-bottom: 8px;">Aturan Pakai</label>
                <input class="input" name="aturan[]" placeholder="Contoh: 3x1" required style="width: 100%;">
            </div>
            <div style="flex: 0.5; display: flex; align-items: flex-end;">
                <button type="button" class="btn secondary" onclick="hapusBaris(this)" style="padding: 12px; width: 100%; border: 1px solid #ffc4cc; color: #a51e31; background: #ffe1e6;">Hapus</button>
            </div>
        </div>
    </div>
    
    <div class="full">
        <button type="button" class="btn secondary" onclick="tambahBaris()" style="width: 100%; border: 1px dashed var(--primary); color: var(--primary); background: transparent;">+ Tambah Obat Lain</button>
    </div>

    <div class="full" style="margin-top: 10px;">
        <button class="btn" name="tambah" style="width: 100%;">Simpan Semua & Kirim ke Konseling</button>
    </div>
  </form>
</section>

<script>
function tambahBaris() {
    const container = document.getElementById('obat-container');
    const firstRow = container.querySelector('.obat-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('select').selectedIndex = 0;
    const inputs = newRow.querySelectorAll('input');
    inputs.forEach(input => input.value = '');
    container.appendChild(newRow);
}

function hapusBaris(btn) {
    const container = document.getElementById('obat-container');
    if (container.querySelectorAll('.obat-row').length > 1) {
        btn.closest('.obat-row').remove();
    } else {
        alert('Minimal harus ada 1 obat!');
    }
}
</script>
<section class="section card"><h2>Obat yang Sudah Disiapkan</h2><div class="table-wrap"><table><tr><th>Resep</th><th>Pasien</th><th>Obat</th><th>Jumlah</th><th>Aturan</th><th>Subtotal</th></tr><?php while (
    $d = mysqli_fetch_assoc($detail)
): ?><tr><td>#<?= $d["resep_id"] ?></td><td><?= e($d["nama"]) ?></td><td><?= e(
    $d["nama_obat"],
) ?></td><td><?= $d["jumlah"] ?></td><td><?= e(
    $d["aturan_pakai"],
) ?></td><td><?= rupiah(
    $d["harga"] * $d["jumlah"],
) ?></td></tr><?php endwhile; ?></table></div></section>
<?php include "../partials/footer.php"; ?>
