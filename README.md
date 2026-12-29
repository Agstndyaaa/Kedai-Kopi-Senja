# Kedai Kopi Senja

Aplikasi kasir berbasis web (PHP & MySQL) dengan login multi-role.

**Nama:** Agustin Nadiya Kusumawati
**NPM:** 2024804100

## Demo Online
https://agustinnadiyaaa.infinityfreeapp.com/Kedai/login.php?i=1

## Akun Login
| Peran | Username | Password |
|---|---|---|
| Owner | owner | owner123 |
| Admin | admin | admin123 |
| Kasir | kasir | kasir123 |

## Hak Akses
- **Owner**: transaksi, riwayat, laporan omzet
- **Admin**: manajemen menu (harga, stok, foto), riwayat
- **Kasir**: transaksi baru, riwayat nota miliknya sendiri

## Fitur
- Manajemen menu (CRUD) dengan foto
- Transaksi multi-item dengan hitung total otomatis dan validasi stok
- Riwayat, detail nota, dan cetak struk
- Laporan penjualan (omzet harian, per kasir, menu terlaris)

## Cara Menjalankan di Komputer Lokal
1. Jalankan XAMPP (Apache dan MySQL).
2. Buat database `db_kedai` di phpMyAdmin.
3. Import file `db_kedai.sql`.
4. Salin semua file ke folder `htdocs/Kedai`.
5. Buka `localhost/Kedai/`.
