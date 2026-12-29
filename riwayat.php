<?php
require 'init.php';
wajib_login();
$judul = 'Riwayat Transaksi';

$u = $_SESSION['user'];
$sql = "SELECT t.id, t.kode_transaksi, t.nama_pelanggan, t.total_bayar, t.tanggal_transaksi, k.nama_lengkap AS kasir
        FROM transaksi t
        LEFT JOIN users k ON t.kasir_id = k.id";

if ($u['role'] === 'Kasir') {
    // Kasir hanya melihat nota miliknya sendiri
    $sql .= " WHERE t.kasir_id = ? ORDER BY t.tanggal_transaksi DESC, t.id DESC";
    $st = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($st, "i", $u['id']);
    mysqli_stmt_execute($st);
    $hasil = mysqli_stmt_get_result($st);
} else {
    $sql .= " ORDER BY t.tanggal_transaksi DESC, t.id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}
include 'header.php';
?>
<h2>Riwayat Transaksi</h2>
<?php if ($u['role'] === 'Kasir'): ?>
    <p>Menampilkan nota yang Anda proses saja.</p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th class="text-right">Total Bayar</th>
            <th>Tanggal</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (mysqli_num_rows($hasil) == 0): ?>
        <tr><td colspan="7" class="text-center">Belum ada transaksi.</td></tr>
    <?php else: $no = 1; while ($t = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($t['kode_transaksi']) ?></td>
            <td><?= e($t['nama_pelanggan']) ?></td>
            <td><?= e($t['kasir'] ?? '-') ?></td>
            <td class="text-right"><?= rupiah($t['total_bayar']) ?></td>
            <td><?= date('d-m-Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
            <td class="text-center"><a href="detail.php?id=<?= (int)$t['id'] ?>" class="btn btn-soft">Lihat Detail</a></td>
        </tr>
    <?php endwhile; endif; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>
