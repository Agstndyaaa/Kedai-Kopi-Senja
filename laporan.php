<?php
require 'init.php';
wajib_role(['Owner']); // omzet bersifat rahasia: hanya Owner
$judul = 'Laporan';

// Filter rentang tanggal (default: awal bulan s/d hari ini)
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
if (!tanggal_valid($tgl_awal)) { $tgl_awal = date('Y-m-01'); }
if (!tanggal_valid($tgl_akhir)) { $tgl_akhir = date('Y-m-d'); }

function ambil($koneksi, $sql, $a, $b) {
    $st = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($st, "ss", $a, $b);
    mysqli_stmt_execute($st);
    return mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
}

// Ringkasan
$ring = ambil($koneksi,
    "SELECT COUNT(*) AS jml, COALESCE(SUM(total_bayar), 0) AS omzet
     FROM transaksi WHERE DATE(tanggal_transaksi) BETWEEN ? AND ?",
    $tgl_awal, $tgl_akhir)[0];

$item = ambil($koneksi,
    "SELECT COALESCE(SUM(d.jumlah), 0) AS total_item
     FROM detail_transaksi d JOIN transaksi t ON d.transaksi_id = t.id
     WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?",
    $tgl_awal, $tgl_akhir)[0];

// Rekap harian
$harian = ambil($koneksi,
    "SELECT DATE(t.tanggal_transaksi) AS tgl,
            COUNT(t.id) AS jml,
            COALESCE(SUM(x.item), 0) AS item,
            SUM(t.total_bayar) AS omzet
     FROM transaksi t
     LEFT JOIN (SELECT transaksi_id, SUM(jumlah) AS item FROM detail_transaksi GROUP BY transaksi_id) x
            ON x.transaksi_id = t.id
     WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?
     GROUP BY DATE(t.tanggal_transaksi)
     ORDER BY tgl DESC",
    $tgl_awal, $tgl_akhir);

// Omzet per kasir
$per_kasir = ambil($koneksi,
    "SELECT COALESCE(k.nama_lengkap, '(Tanpa kasir)') AS kasir,
            COUNT(t.id) AS jml,
            SUM(t.total_bayar) AS omzet
     FROM transaksi t
     LEFT JOIN users k ON t.kasir_id = k.id
     WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?
     GROUP BY k.id, k.nama_lengkap
     ORDER BY omzet DESC",
    $tgl_awal, $tgl_akhir);

// Menu terlaris
$terlaris = ambil($koneksi,
    "SELECT m.nama_menu, m.kategori, SUM(d.jumlah) AS qty, SUM(d.subtotal) AS pendapatan
     FROM detail_transaksi d
     JOIN transaksi t ON d.transaksi_id = t.id
     JOIN menus m ON d.menu_id = m.id
     WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?
     GROUP BY m.id, m.nama_menu, m.kategori
     ORDER BY qty DESC",
    $tgl_awal, $tgl_akhir);

include 'header.php';
?>
<h2>Laporan Penjualan</h2>
<p>Periode: <?= date('d-m-Y', strtotime($tgl_awal)) ?> s/d <?= date('d-m-Y', strtotime($tgl_akhir)) ?></p>

<div class="box no-print">
    <form method="GET">
        Dari: <input type="date" name="tgl_awal" value="<?= e($tgl_awal) ?>">
        Sampai: <input type="date" name="tgl_akhir" value="<?= e($tgl_akhir) ?>">
        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" class="btn btn-soft" onclick="window.print()">Print</button>
    </form>
</div>

<div class="cards">
    <div class="card"><small>Total Omzet</small><strong><?= rupiah($ring['omzet']) ?></strong></div>
    <div class="card"><small>Jumlah Transaksi</small><strong><?= (int)$ring['jml'] ?></strong></div>
    <div class="card"><small>Total Item Terjual</small><strong><?= (int)$item['total_item'] ?> pcs</strong></div>
</div>

<h3>Rekap Per Hari</h3>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th class="text-center">Jumlah Transaksi</th>
            <th class="text-center">Total Item</th>
            <th class="text-right">Omzet</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($harian)): ?>
        <tr><td colspan="4" class="text-center">Tidak ada transaksi pada periode ini.</td></tr>
    <?php else: foreach ($harian as $h): ?>
        <tr>
            <td><?= date('d-m-Y', strtotime($h['tgl'])) ?></td>
            <td class="text-center"><?= (int)$h['jml'] ?></td>
            <td class="text-center"><?= (int)$h['item'] ?></td>
            <td class="text-right"><?= rupiah($h['omzet']) ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>

<h3>Omzet Per Kasir</h3>
<table>
    <thead>
        <tr>
            <th>Kasir</th>
            <th class="text-center">Jumlah Transaksi</th>
            <th class="text-right">Omzet</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($per_kasir)): ?>
        <tr><td colspan="3" class="text-center">Tidak ada data pada periode ini.</td></tr>
    <?php else: foreach ($per_kasir as $k): ?>
        <tr>
            <td><?= e($k['kasir']) ?></td>
            <td class="text-center"><?= (int)$k['jml'] ?></td>
            <td class="text-right"><?= rupiah($k['omzet']) ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>

<h3>Menu Terlaris</h3>
<table>
    <thead>
        <tr>
            <th class="text-center">Peringkat</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th class="text-center">Qty Terjual</th>
            <th class="text-right">Pendapatan</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($terlaris)): ?>
        <tr><td colspan="5" class="text-center">Tidak ada data pada periode ini.</td></tr>
    <?php else: $r = 1; foreach ($terlaris as $t): ?>
        <tr>
            <td class="text-center"><?= $r++ ?></td>
            <td><?= e($t['nama_menu']) ?></td>
            <td><?= e($t['kategori']) ?></td>
            <td class="text-center"><?= (int)$t['qty'] ?></td>
            <td class="text-right"><?= rupiah($t['pendapatan']) ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>
