<?php
require 'init.php';
require 'foto_helper.php';
wajib_role(['Owner', 'Admin']);
$judul = 'Tambah Menu';
$kategori_list = ['Kopi', 'Non-Kopi', 'Makanan'];

$nama = ''; $kategori = 'Kopi'; $harga = ''; $stok = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_menu'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if ($nama === '' || strlen($nama) > 100) {
        $error = 'Nama menu wajib diisi (maksimal 100 karakter).';
    } elseif (!in_array($kategori, $kategori_list, true)) {
        $error = 'Kategori tidak valid.';
    } elseif (!ctype_digit((string)$harga) || !ctype_digit((string)$stok)) {
        $error = 'Harga dan stok harus berupa angka 0 atau lebih.';
    } else {
        $foto = simpan_foto($_FILES['foto'] ?? null, $error);
        if ($error === '') {
            $h = (int)$harga; $s = (int)$stok;
            $st = mysqli_prepare($koneksi, "INSERT INTO menus (nama_menu, kategori, harga, stok, foto) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($st, "ssiis", $nama, $kategori, $h, $s, $foto);
            mysqli_stmt_execute($st);
            header('Location: menu.php?pesan=' . urlencode('Menu berhasil ditambahkan.'));
            exit;
        }
    }
}
include 'header.php';
?>
<h2>Tambah Menu</h2>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="box">
<form method="POST" enctype="multipart/form-data">
    <div class="field">
        <label>Nama Menu</label>
        <input type="text" name="nama_menu" value="<?= e($nama) ?>" required>
    </div>
    <div class="field">
        <label>Kategori</label>
        <select name="kategori">
            <?php foreach ($kategori_list as $k): ?>
                <option value="<?= e($k) ?>" <?= $k === $kategori ? 'selected' : '' ?>><?= e($k) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" min="0" value="<?= e($harga) ?>" required>
    </div>
    <div class="field">
        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= e($stok) ?>" required>
    </div>
    <div class="field">
        <label>Foto Menu (JPG/PNG/WEBP, maks 2 MB)</label>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
    </div>
    <button type="submit" class="btn">Simpan</button>
    <a href="menu.php" class="btn btn-soft">Batal</a>
</form>
</div>
<?php include 'footer.php'; ?>
