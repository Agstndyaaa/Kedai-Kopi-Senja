<?php
require 'init.php';
wajib_login();
header('Location: ' . halaman_awal($_SESSION['user']['role']));
exit;
