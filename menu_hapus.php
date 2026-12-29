<?php
require 'init.php';
require 'foto_helper.php';
wajib_role(['Owner', 'Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: menu.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

// Menu yang sudah pernah dipakai transaksi tidak boleh dihapus (menjaga riwayat nota)
$cek = mysqli_prepare($koneksi, "SELECT COUNT(*) AS jml FROM detail_transaksi WHERE menu_id = ?");
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
$jml = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($cek))['jml'];

if ($jml > 0) {
    header('Location: menu.php?pesan=' . urlencode('Menu tidak bisa dihapus karena sudah dipakai di transaksi. Ubah stoknya menjadi 0 saja.'));
    exit;
}

// Ambil nama foto dulu supaya file-nya ikut terhapus
$ft = mysqli_prepare($koneksi, "SELECT foto FROM menus WHERE id = ?");
mysqli_stmt_bind_param($ft, "i", $id);
mysqli_stmt_execute($ft);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($ft));

$del = mysqli_prepare($koneksi, "DELETE FROM menus WHERE id = ?");
mysqli_stmt_bind_param($del, "i", $id);
mysqli_stmt_execute($del);

if ($row) {
    hapus_foto($row['foto'] ?? null);
}

header('Location: menu.php?pesan=' . urlencode('Menu berhasil dihapus.'));
exit;
