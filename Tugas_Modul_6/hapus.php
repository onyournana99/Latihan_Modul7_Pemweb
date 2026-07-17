<?php
// hapus.php
// Menghapus data produk berdasarkan id, lalu kembali ke halaman utama

include "koneksi.php";

if (isset($_GET['id'])) {
    $id_produk = (int) $_GET['id'];

    $query = "DELETE FROM produk WHERE id_produk = $id_produk";
    mysqli_query($koneksi, $query);
}

header("Location: index.php");
exit();
?>