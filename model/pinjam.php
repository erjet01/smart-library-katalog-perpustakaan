<?php
function cekstok($conn, $id_buku) {
    $q = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
    if (!$q || mysqli_num_rows($q) === 0) return 0;
    $d = mysqli_fetch_assoc($q);
    return (int)$d['stok'];
}
?>