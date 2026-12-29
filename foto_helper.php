<?php
// Fungsi bantu untuk foto menu (dipakai menu.php, menu_tambah.php, menu_edit.php, menu_hapus.php)
const FOTO_DIR = __DIR__ . '/uploads/';

// Simpan foto upload. Mengembalikan nama file baru, atau null kalau tidak ada upload / gagal.
// Kalau gagal, pesan dimasukkan ke $error.
function simpan_foto($berkas, &$error) {
    if (!$berkas || $berkas['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // tidak upload foto, tidak apa-apa
    }
    if ($berkas['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload foto gagal (kode ' . $berkas['error'] . '). Coba foto yang lebih kecil.';
        return null;
    }
    if ($berkas['size'] > 2 * 1024 * 1024) {
        $error = 'Ukuran foto maksimal 2 MB.';
        return null;
    }

    // Cek isi file benar-benar gambar (bukan sekadar nama file)
    $info = @getimagesize($berkas['tmp_name']);
    $boleh = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($boleh[$info[2]])) {
        $error = 'Foto harus berformat JPG, PNG, atau WEBP.';
        return null;
    }

    if (!is_dir(FOTO_DIR)) {
        mkdir(FOTO_DIR, 0755, true);
    }
    $nama = 'menu_' . bin2hex(random_bytes(8)) . '.' . $boleh[$info[2]];
    if (!move_uploaded_file($berkas['tmp_name'], FOTO_DIR . $nama)) {
        $error = 'Gagal menyimpan foto ke folder uploads.';
        return null;
    }
    return $nama;
}

// Hapus file foto dari folder uploads
function hapus_foto($nama) {
    if ($nama && preg_match('/^menu_[a-f0-9]{16}\.(jpg|png|webp)$/', $nama)) {
        $path = FOTO_DIR . $nama;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

// Tampilkan foto menu (atau kotak pengganti kalau belum ada foto)
function foto_html($nama, $ukuran = 60) {
    if ($nama && is_file(FOTO_DIR . $nama)) {
        return '<img src="uploads/' . e($nama) . '" alt="" style="width:' . (int)$ukuran . 'px;height:' . (int)$ukuran . 'px;object-fit:cover;border-radius:8px;">';
    }
    return '<div style="width:' . (int)$ukuran . 'px;height:' . (int)$ukuran . 'px;background:#fde4ee;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:' . (int)($ukuran / 2) . 'px;">&#9749;</div>';
}
