<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php?pesan=' . urlencode('Anda sudah logout.'));
exit;
