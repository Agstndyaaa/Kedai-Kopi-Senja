<?php
require 'init.php';
require 'foto_helper.php';
wajib_role(['Owner', 'Kasir']);
$judul = 'Transaksi Baru';

// Hanya menu yang stoknya masih ada
$hasil = mysqli_query($koneksi, "SELECT id, nama_menu, kategori, harga, stok, foto FROM menus WHERE stok > 0 ORDER BY kategori, nama_menu");
$menus = [];
while ($m = mysqli_fetch_assoc($hasil)) {
    $ada_foto = !empty($m['foto']) && is_file(FOTO_DIR . $m['foto']);
    $menus[] = [
        'id' => (int)$m['id'],
        'nama_menu' => $m['nama_menu'],
        'kategori' => $m['kategori'],
        'harga' => (int)$m['harga'],
        'stok' => (int)$m['stok'],
        'foto' => $ada_foto ? 'uploads/' . $m['foto'] : '',
    ];
}
include 'header.php';
?>
<h2>Form Transaksi Kasir</h2>
<p>Kasir bertugas: <strong><?= e($_SESSION['user']['nama_lengkap']) ?></strong></p>

<?php if (empty($menus)): ?>
    <div class="alert alert-error">Belum ada menu dengan stok tersedia. Minta Admin menambahkan menu atau stok.</div>
<?php else: ?>
<div class="box">
<form method="POST" action="transaksi_simpan.php" onsubmit="return cekForm()">
    <div class="field">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" id="nama_pelanggan" maxlength="100" required>
    </div>

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Menu</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="baris"></tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right">TOTAL BAYAR</td>
                <td colspan="2" id="total_bayar">Rp 0</td>
            </tr>
        </tfoot>
    </table>
    <br>
    <button type="button" class="btn btn-soft" onclick="tambahBaris()">+ Tambah Item</button>
    <button type="submit" class="btn">Simpan Transaksi</button>
</form>
</div>

<script>
const daftarMenu = <?= json_encode($menus) ?>;

const rp = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

function esc(teks) {
    const d = document.createElement('div');
    d.textContent = teks;
    return d.innerHTML;
}

const kotakKosong = '<div style="width:50px;height:50px;background:#fde4ee;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:24px;">&#9749;</div>';

function tambahBaris() {
    const tr = document.createElement('tr');
    let opsi = '<option value="">-- Pilih Menu --</option>';
    daftarMenu.forEach(m => {
        opsi += `<option value="${m.id}" data-harga="${m.harga}" data-stok="${m.stok}" data-foto="${esc(m.foto)}">${esc(m.nama_menu)} (${esc(m.kategori)}) - Stok: ${m.stok}</option>`;
    });
    tr.innerHTML = `
        <td class="foto">${kotakKosong}</td>
        <td><select name="menu_id[]" onchange="hitungBaris(this)">${opsi}</select></td>
        <td class="harga">Rp 0</td>
        <td><input type="number" name="jumlah[]" min="1" value="1" style="width:80px" oninput="hitungBaris(this)"></td>
        <td class="subtotal">Rp 0</td>
        <td><button type="button" class="btn btn-danger" onclick="hapusBaris(this)">X</button></td>
    `;
    document.getElementById('baris').appendChild(tr);
}

function hitungBaris(el) {
    const tr = el.closest('tr');
    const select = tr.querySelector('select');
    const input = tr.querySelector('input');
    const opt = select.options[select.selectedIndex];
    const harga = parseInt(opt.getAttribute('data-harga')) || 0;
    const stok = parseInt(opt.getAttribute('data-stok')) || 0;
    const foto = opt.getAttribute('data-foto') || '';
    let jumlah = parseInt(input.value) || 0;

    // Tampilkan foto menu yang dipilih
    tr.querySelector('.foto').innerHTML = foto
        ? `<img src="${foto}" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:8px;">`
        : kotakKosong;

    if (stok > 0) {
        input.max = stok;
        if (jumlah > stok) {
            alert('Jumlah melebihi stok! Sisa stok menu ini: ' + stok);
            jumlah = stok;
            input.value = stok;
        }
    }
    tr.querySelector('.harga').textContent = rp(harga);
    tr.querySelector('.subtotal').textContent = rp(harga * jumlah);
    hitungTotal();
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('#baris tr').forEach(tr => {
        const select = tr.querySelector('select');
        const opt = select.options[select.selectedIndex];
        const harga = parseInt(opt.getAttribute('data-harga')) || 0;
        const jumlah = parseInt(tr.querySelector('input').value) || 0;
        total += harga * jumlah;
    });
    document.getElementById('total_bayar').textContent = rp(total);
}

function hapusBaris(btn) {
    btn.closest('tr').remove();
    hitungTotal();
}

function cekForm() {
    let ada = false;
    document.querySelectorAll('#baris tr').forEach(tr => {
        if (tr.querySelector('select').value !== '') ada = true;
    });
    if (!ada) {
        alert('Pilih minimal satu menu dulu!');
        return false;
    }
    return true;
}

window.onload = tambahBaris;
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>
