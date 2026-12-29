<?php
// File bersama: sesi login, koneksi, zona waktu, fungsi bantu
session_start();
include __DIR__ . '/koneksi.php';

date_default_timezone_set('Asia/Jakarta');
mysqli_set_charset($koneksi, 'utf8mb4');
mysqli_query($koneksi, "SET time_zone = '+07:00'");

// Aman menampilkan teks ke HTML
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Format rupiah: 15000 -> Rp 15.000
function rupiah($angka) {
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

// Cek format tanggal YYYY-MM-DD
function tanggal_valid($tgl) {
    return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$tgl);
}

// ===== Fungsi login & hak akses =====

// Data user yang sedang login (atau null)
function user_login() {
    return $_SESSION['user'] ?? null;
}

// Halaman awal sesuai peran
function halaman_awal($role) {
    if ($role === 'Kasir') return 'transaksi_baru.php';
    if ($role === 'Admin') return 'menu.php';
    return 'laporan.php'; // Owner
}

// Wajib login, kalau belum diarahkan ke login.php
function wajib_login() {
    if (!user_login()) {
        header('Location: login.php');
        exit;
    }
}

// Wajib punya salah satu peran yang diizinkan
function wajib_role($diizinkan) {
    wajib_login();
    if (!in_array($_SESSION['user']['role'], $diizinkan, true)) {
        tolak_akses();
    }
}

// Tampilkan halaman "Akses Ditolak" lalu berhenti
function tolak_akses() {
    global $koneksi;
    http_response_code(403);
    $judul = 'Akses Ditolak';
    include __DIR__ . '/header.php';
    echo '<h2>Akses Ditolak</h2>';
    echo '<div class="alert alert-error">Peran Anda (' . e($_SESSION['user']['role']) . ') tidak memiliki izin untuk membuka halaman ini.</div>';
    echo '<a href="' . e(halaman_awal($_SESSION['user']['role'])) . '" class="btn">Kembali ke halaman utama</a>';
    include __DIR__ . '/footer.php';
    exit;
}
?>
