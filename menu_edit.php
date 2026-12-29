<?php
require 'init.php';
require 'foto_helper.php';
wajib_role(['Owner', 'Admin']);
$judul = 'Ubah Menu';
$kategori_list = ['Kopi', 'Non-Kopi', 'Makanan'];

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$st = mysqli_prepare($koneksi, "SELECT * FROM menus WHERE id = ?");
mysqli_stmt_bind_param($st, "i", $id);
mysqli_stmt_execute($st);
$menu = mysqli_fetch_assoc(mysqli_stmt_get_result($st));

if (!$menu) {
    header('Location: menu.php?pesan=' . urlencode('Menu tidak ditemukan.'));
    exit;
}

$nama = $menu['nama_menu']; $kategori = $menu['kategori'];
$harga = $menu['harga']; $stok = $menu['stok']; $error = '';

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
        $foto_baru = simpan_foto($_FILES['foto'] ?? null, $error);
        if ($error === '') {
            $h = (int)$harga; $s = (int)$stok;
            if ($foto_baru !== null) {
                // Ganti foto: simpan nama baru, hapus file lama
                $up = mysqli_prepare($koneksi, "UPDATE menus SET nama_menu = ?, kategori = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
                mysqli_stmt_bind_param($up, "ssiisi", $nama, $kategori, $h, $s, $foto_baru, $id);
                mysqli_stmt_execute($up);
                hapus_foto($menu['foto'] ?? null);
            } else {
                $up = mysqli_prepare($koneksi, "UPDATE menus SET nama_menu = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?");
                mysqli_stmt_bind_param($up, "ssiii", $nama, $kategori, $h, $s, $id);
                mysqli_stmt_execute($up);
            }
            header('Location: menu.php?pesan=' . urlencode('Menu berhasil diubah.'));
            exit;
        }
    }
}
include 'header.php';
?>
<h2>Ubah Menu</h2>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="box">
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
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
        <label>Foto Saat Ini</label>
        <?= foto_html($menu['foto'] ?? null, 100) ?>
    </div>
    <div class="field">
        <label>Ganti Foto (kosongkan jika tidak diganti)</label>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
    </div>
    <button type="submit" class="btn">Simpan Perubahan</button>
    <a href="menu.php" class="btn btn-soft">Batal</a>
</form>
</div>
<?php include 'footer.php'; ?>
