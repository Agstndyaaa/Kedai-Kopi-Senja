<?php /* Butuh $judul. Fungsi dari init.php */
$u = user_login();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Kedai Kopi Senja') ?> - Kedai Kopi Senja</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="nav no-print">
    <span class="brand">&#9749; Kedai Kopi Senja</span>
    <?php if ($u): $r = $u['role']; ?>
        <?php if (in_array($r, ['Owner', 'Admin'])): ?><a href="menu.php">Menu</a><?php endif; ?>
        <?php if (in_array($r, ['Owner', 'Kasir'])): ?><a href="transaksi_baru.php">Transaksi Baru</a><?php endif; ?>
        <a href="riwayat.php">Riwayat</a>
        <?php if ($r === 'Owner'): ?><a href="laporan.php">Laporan</a><?php endif; ?>
        <span class="spasi"></span>
        <span class="user"><?= e($u['nama_lengkap']) ?> (<?= e($r) ?>)</span>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</div>
<div style="text-align:center; padding:8px; background:#fde4ee; color:#5a3a46; font-size:13px; border-bottom:1px solid #f4cddd;">
    Nama: Agustin Nadiya Kusumawati &nbsp;|&nbsp; NPM: 2024804100
</div>
<div class="wrap">
