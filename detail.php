<?php
require 'init.php';
wajib_login();
$judul = 'Detail Transaksi';

$id = (int)($_GET['id'] ?? 0);

$st = mysqli_prepare($koneksi, "SELECT t.*, k.nama_lengkap AS kasir
                                FROM transaksi t
                                LEFT JOIN users k ON t.kasir_id = k.id
                                WHERE t.id = ?");
mysqli_stmt_bind_param($st, "i", $id);
mysqli_stmt_execute($st);
$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($st));

if (!$trx) {
    header('Location: riwayat.php');
    exit;
}

// Kasir hanya boleh membuka nota miliknya sendiri
if ($_SESSION['user']['role'] === 'Kasir' && (int)$trx['kasir_id'] !== (int)$_SESSION['user']['id']) {
    tolak_akses();
}

$sd = mysqli_prepare($koneksi, "SELECT d.harga_satuan, d.jumlah, d.subtotal, m.nama_menu
                                FROM detail_transaksi d
                                JOIN menus m ON d.menu_id = m.id
                                WHERE d.transaksi_id = ?
                                ORDER BY d.id");
mysqli_stmt_bind_param($sd, "i", $id);
mysqli_stmt_execute($sd);
$items = mysqli_fetch_all(mysqli_stmt_get_result($sd), MYSQLI_ASSOC);

$total_item = 0;
foreach ($items as $it) { $total_item += $it['jumlah']; }

include 'header.php';
?>
<h2 class="no-print">Detail Transaksi</h2>

<?php if (!empty($_GET['baru'])): ?>
    <div class="alert no-print">Transaksi berhasil disimpan, stok sudah diperbarui.</div>
<?php endif; ?>

<div class="box">
    <div class="struk">
        <div class="text-center">
            <strong>KEDAI KOPI SENJA</strong><br>
            Terima kasih sudah mampir
        </div>
        <div class="garis"></div>
        <table style="border:none">
            <tr><td style="border:none;padding:2px 0">Kode</td><td style="border:none;padding:2px 0">: <?= e($trx['kode_transaksi']) ?></td></tr>
            <tr><td style="border:none;padding:2px 0">Pelanggan</td><td style="border:none;padding:2px 0">: <?= e($trx['nama_pelanggan']) ?></td></tr>
            <tr><td style="border:none;padding:2px 0">Kasir</td><td style="border:none;padding:2px 0">: <?= e($trx['kasir'] ?? '-') ?></td></tr>
            <tr><td style="border:none;padding:2px 0">Tanggal</td><td style="border:none;padding:2px 0">: <?= date('d-m-Y H:i', strtotime($trx['tanggal_transaksi'])) ?></td></tr>
        </table>
        <div class="garis"></div>
        <?php foreach ($items as $it): ?>
            <div><?= e($it['nama_menu']) ?></div>
            <div style="display:flex;justify-content:space-between">
                <span><?= (int)$it['jumlah'] ?> x <?= rupiah($it['harga_satuan']) ?></span>
                <span><?= rupiah($it['subtotal']) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="garis"></div>
        <div style="display:flex;justify-content:space-between"><span>Total Item</span><span><?= (int)$total_item ?></span></div>
        <div style="display:flex;justify-content:space-between"><strong>TOTAL BAYAR</strong><strong><?= rupiah($trx['total_bayar']) ?></strong></div>
        <div class="garis"></div>
        <div class="text-center">-- Terima Kasih --</div>
    </div>
</div>

<p class="no-print">
    <button type="button" class="btn" onclick="window.print()">Cetak Struk</button>
    <a href="riwayat.php" class="btn btn-soft">&larr; Kembali ke Riwayat</a>
</p>
<?php include 'footer.php'; ?>
