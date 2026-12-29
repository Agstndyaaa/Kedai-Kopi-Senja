<?php
require 'init.php';
require 'foto_helper.php';
wajib_role(['Owner', 'Admin']);
$judul = 'Manajemen Menu';

$hasil = mysqli_query($koneksi, "SELECT * FROM menus ORDER BY kategori, nama_menu");
include 'header.php';
?>
<h2>Manajemen Menu</h2>

<?php if (!empty($_GET['pesan'])): ?>
    <div class="alert"><?= e($_GET['pesan']) ?></div>
<?php endif; ?>

<p><a href="menu_tambah.php" class="btn">+ Tambah Menu</a></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th class="text-right">Harga</th>
            <th class="text-center">Sisa Stok</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (mysqli_num_rows($hasil) == 0): ?>
        <tr><td colspan="7" class="text-center">Belum ada menu.</td></tr>
    <?php else: $no = 1; while ($m = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= foto_html($m['foto'] ?? null, 60) ?></td>
            <td><?= e($m['nama_menu']) ?></td>
            <td><?= e($m['kategori']) ?></td>
            <td class="text-right"><?= rupiah($m['harga']) ?></td>
            <td class="text-center"><?= (int)$m['stok'] ?></td>
            <td class="text-center">
                <a href="menu_edit.php?id=<?= (int)$m['id'] ?>" class="btn btn-soft">Ubah</a>
                <form method="POST" action="menu_hapus.php" style="display:inline"
                      onsubmit="return confirm('Hapus menu <?= e(addslashes($m['nama_menu'])) ?>?');">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endwhile; endif; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>
