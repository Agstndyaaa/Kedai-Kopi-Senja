<?php
require 'init.php';
wajib_role(['Owner', 'Kasir']);
// Supaya error database menjadi Exception (bisa ditangkap try/catch)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: transaksi_baru.php');
    exit;
}

$kasir_id = (int)$_SESSION['user']['id'];
$nama = trim($_POST['nama_pelanggan'] ?? '');
$menu_arr = $_POST['menu_id'] ?? [];
$jumlah_arr = $_POST['jumlah'] ?? [];

// Gabungkan baris yang memilih menu sama (jumlah dijumlahkan)
$items = [];
foreach ($menu_arr as $i => $mid) {
    $mid = (int)$mid;
    $qty = (int)($jumlah_arr[$i] ?? 0);
    if ($mid <= 0 || $qty <= 0) continue;
    $items[$mid] = ($items[$mid] ?? 0) + $qty;
}

$error = '';
$mulai = false;

try {
    if ($nama === '') {
        throw new Exception('Nama pelanggan wajib diisi.');
    }
    if (empty($items)) {
        throw new Exception('Belum ada item menu yang dipilih.');
    }

    mysqli_begin_transaction($koneksi);
    $mulai = true;

    // 1. Validasi stok SEMUA item di server (harga diambil dari database, bukan dari form)
    $stmt_menu = mysqli_prepare($koneksi, "SELECT nama_menu, harga, stok FROM menus WHERE id = ? FOR UPDATE");
    $detail = [];
    $total = 0;

    foreach ($items as $mid => $qty) {
        mysqli_stmt_bind_param($stmt_menu, "i", $mid);
        mysqli_stmt_execute($stmt_menu);
        $m = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_menu));

        if (!$m) {
            throw new Exception('Ada menu yang tidak ditemukan di database.');
        }
        if ($qty > (int)$m['stok']) {
            throw new Exception('Stok "' . $m['nama_menu'] . '" tidak cukup (sisa ' . $m['stok'] . ', diminta ' . $qty . '). Transaksi dibatalkan.');
        }
        $subtotal = (int)$m['harga'] * $qty;
        $detail[] = ['menu_id' => $mid, 'harga' => (int)$m['harga'], 'qty' => $qty, 'subtotal' => $subtotal];
        $total += $subtotal;
    }

    // 2. Buat kode transaksi: TRX-YYYYMMDD-001
    $prefix = 'TRX-' . date('Ymd') . '-';
    $res = mysqli_query($koneksi, "SELECT MAX(kode_transaksi) AS mx FROM transaksi WHERE kode_transaksi LIKE '" . $prefix . "%' FOR UPDATE");
    $row = mysqli_fetch_assoc($res);
    $no = 1;
    if (!empty($row['mx'])) {
        $no = (int)substr($row['mx'], -3) + 1;
    }
    $kode = $prefix . str_pad($no, 3, '0', STR_PAD_LEFT);

    // 3. Simpan ke tabel transaksi (beserta kasir yang memproses)
    $ins = mysqli_prepare($koneksi, "INSERT INTO transaksi (kode_transaksi, nama_pelanggan, total_bayar, kasir_id) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($ins, "ssii", $kode, $nama, $total, $kasir_id);
    mysqli_stmt_execute($ins);
    $transaksi_id = mysqli_insert_id($koneksi);

    // 4. Simpan detail + kurangi stok
    $ins_d = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (transaksi_id, menu_id, harga_satuan, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)");
    $upd = mysqli_prepare($koneksi, "UPDATE menus SET stok = stok - ? WHERE id = ?");

    foreach ($detail as $d) {
        mysqli_stmt_bind_param($ins_d, "iiiii", $transaksi_id, $d['menu_id'], $d['harga'], $d['qty'], $d['subtotal']);
        mysqli_stmt_execute($ins_d);

        mysqli_stmt_bind_param($upd, "ii", $d['qty'], $d['menu_id']);
        mysqli_stmt_execute($upd);
    }

    mysqli_commit($koneksi);
    header('Location: detail.php?id=' . $transaksi_id . '&baru=1');
    exit;

} catch (Exception $ex) {
    if ($mulai) {
        mysqli_rollback($koneksi);
    }
    $error = $ex->getMessage();
}

$judul = 'Transaksi Gagal';
include 'header.php';
?>
<h2>Transaksi Gagal</h2>
<div class="alert alert-error"><?= e($error) ?></div>
<p>Tidak ada data yang tersimpan dan stok tidak berubah.</p>
<a href="transaksi_baru.php" class="btn">&larr; Kembali ke Form Transaksi</a>
<?php include 'footer.php'; ?>
