<?php
include __DIR__ . '/../config/koneksi.php';
$_SESSION = [];
session_destroy();
header("Location: ../view/auth/login.php");
exit;