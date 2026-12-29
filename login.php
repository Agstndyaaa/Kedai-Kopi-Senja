<?php
require 'init.php';

// Kalau sudah login, langsung ke halaman utama
if (user_login()) {
    header('Location: ' . halaman_awal($_SESSION['user']['role']));
    exit;
}

$judul = 'Login';
$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = mysqli_prepare($koneksi, "SELECT id, nama_lengkap, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($st, "s", $username);
    mysqli_stmt_execute($st);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($st));

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$u['id'],
            'nama_lengkap' => $u['nama_lengkap'],
            'username' => $u['username'],
            'role' => $u['role'],
        ];
        header('Location: ' . halaman_awal($u['role']));
        exit;
    }
    $error = 'Username atau password salah.';
}
include 'header.php';
?>
<div class="login-box box">
    <h2 style="text-align:center">&#9749; Login Kedai Kopi Senja</h2>
    <?php if (!empty($_GET['pesan'])): ?><div class="alert"><?= e($_GET['pesan']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <div class="field">
            <label>Username</label>
            <input type="text" name="username" value="<?= e($username) ?>" required autofocus>
        </div>
        <div class="field">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Masuk</button>
    </form>
</div>
<?php include 'footer.php'; ?>
