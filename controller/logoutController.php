<?php
include __DIR__ . '/../config/koneksi.php';
$_SESSION = [];
session_destroy();

// Header redirect pakai path absolut dari root web
// controller/ ada di katalog_perpus/controller/
// login.php ada di katalog_perpus/view/auth/login.php
// Jadi dari controller naik 1x ke katalog_perpus, lalu masuk view/auth/
header("Location: ../view/auth/login.php?status=logout");
exit;