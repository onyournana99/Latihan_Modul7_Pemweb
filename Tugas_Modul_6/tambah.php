<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];

    $query = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama_produk', $harga, $stok)";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            padding-top: 40px;
        }
        .form-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type=text], input[type=number] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-simpan {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #27ae60;
            border: none;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }
        .btn-simpan:hover {
            background-color: #219150;
        }
        .btn-kembali {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: #555;
            text-decoration: none;
        }
        .error {
            color: #c0392b;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah Produk Baru</h2>

        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" action="tambah.php">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" required>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" min="0" required>

            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required>

            <button type="submit" class="btn-simpan">Simpan</button>
        </form>

        <a href="index.php" class="btn-kembali">&larr; Kembali ke Halaman Utama</a>
    </div>
</body>
</html>