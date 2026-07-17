<?php
// index.php
// Halaman utama: menampilkan semua data produk

include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk ASC");
$totalItem = mysqli_num_rows($query);

$totalStok = 0;
$totalNilai = 0;
$rows = [];
while ($row = mysqli_fetch_assoc($query)) {
    $rows[] = $row;
    $totalStok += (int) $row['stok'];
    $totalNilai += (int) $row['stok'] * (int) $row['harga'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Produk — Toko Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #17212B;
            --ink-soft: #5B6472;
            --paper: #F3F1EC;
            --card: #FFFFFF;
            --line: #E3DFD3;
            --accent: #0E7C66;
            --accent-soft: #E3F3EE;
            --amber: #B8791F;
            --amber-soft: #FCEFDA;
            --danger: #B23A2E;
            --danger-soft: #FBEAE7;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--paper);
            background-image:
                radial-gradient(circle at 1px 1px, rgba(23,33,43,0.05) 1px, transparent 0);
            background-size: 22px 22px;
            font-family: 'Poppins', sans-serif;
            color: var(--ink);
            padding: 48px 20px 80px;
        }
        .wrap {
            max-width: 880px;
            margin: 0 auto;
        }
        .masthead {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--ink);
        }
        .masthead .eyebrow {
            font-family: 'Poppins', monospace;
            font-size: 12px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin: 0 0 6px;
        }
        .masthead h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.01em;
        }
        .btn-tambah {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: var(--ink);
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
            white-space: nowrap;
            transition: transform 0.12s ease, background 0.12s ease;
        }
        .btn-tambah:hover {
            background: var(--accent);
            transform: translateY(-1px);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--line);
            border: 1px solid var(--line);
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 28px;
        }
        .summary div {
            background: var(--card);
            padding: 16px 20px;
        }
        .summary .label {
            font-family: 'Poppins', monospace;
            font-size: 11px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: 6px;
        }
        .summary .value {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 700;
        }

        .receipt {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(23,33,43,0.06);
            overflow: hidden;
        }
        .receipt-head {
            display: grid;
            grid-template-columns: 56px 1fr 110px 70px 150px;
            gap: 10px;
            padding: 14px 22px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-soft);
            border-bottom: 1px dashed var(--line);
        }
        .row {
            display: grid;
            grid-template-columns: 56px 1fr 110px 70px 150px;
            gap: 10px;
            align-items: center;
            padding: 16px 22px;
            border-bottom: 1px dashed var(--line);
        }
        .row:last-child { border-bottom: none; }
        .row:hover { background: #FAF9F5; }

        .col-id {
            font-family: 'Poppins', monospace;
            color: var(--ink-soft);
            font-size: 13px;
        }
        .col-nama {
            font-weight: 600;
            font-size: 15px;
        }
        .col-harga {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
        }
        .badge-stok {
            display: inline-block;
            font-family: 'Poppins', monospace;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 20px;
            background: var(--accent-soft);
            color: var(--accent);
        }
        .badge-stok.low {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .aksi { display: flex; gap: 8px; justify-content: flex-end; }
        .aksi a {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 13px;
            padding: 7px 13px;
            border-radius: 3px;
            text-decoration: none;
            border: 1px solid transparent;
        }
        .btn-edit {
            color: var(--amber);
            background: var(--amber-soft);
        }
        .btn-edit:hover { border-color: var(--amber); }
        .btn-hapus {
            color: var(--danger);
            background: var(--danger-soft);
        }
        .btn-hapus:hover { border-color: var(--danger); }

        .kosong {
            padding: 50px 20px;
            text-align: center;
            color: var(--ink-soft);
            font-family: 'Poppins', monospace;
            font-size: 13px;
        }

        footer.foot {
            margin-top: 18px;
            text-align: center;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            color: var(--ink-soft);
            letter-spacing: 0.06em;
        }

        @media (max-width: 620px) {
            .masthead { flex-direction: column; align-items: flex-start; gap: 14px; }
            .summary { grid-template-columns: 1fr; }
            .receipt-head { display: none; }
            .row {
                grid-template-columns: 1fr;
                gap: 6px;
                position: relative;
                padding: 16px 18px;
            }
            .col-id { position: absolute; top: 16px; right: 18px; }
            .aksi { justify-content: flex-start; margin-top: 6px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="masthead">
            <div>
                <p class="eyebrow">Toko Online · Manajemen Stok</p>
                <h1>Daftar Produk</h1>
            </div>
            <a href="tambah.php" class="btn-tambah">+ Tambah Produk</a>
        </div>

        <div class="summary">
            <div>
                <div class="label">Jumlah SKU</div>
                <div class="value"><?= $totalItem ?></div>
            </div>
            <div>
                <div class="label">Total Stok</div>
                <div class="value"><?= number_format($totalStok, 0, ',', '.') ?></div>
            </div>
            <div>
                <div class="label">Nilai Persediaan</div>
                <div class="value">Rp <?= number_format($totalNilai, 0, ',', '.') ?></div>
            </div>
        </div>

        <div class="receipt">
            <div class="receipt-head">
                <div>ID</div>
                <div>Nama Produk</div>
                <div>Harga</div>
                <div>Stok</div>
                <div style="text-align:right">Aksi</div>
            </div>

            <?php if ($totalItem > 0): ?>
                <?php foreach ($rows as $row): ?>
                    <?php $stokRendah = (int) $row['stok'] <= 10; ?>
                    <div class="row">
                        <div class="col-id">#<?= str_pad($row['id_produk'], 3, '0', STR_PAD_LEFT) ?></div>
                        <div class="col-nama"><?= htmlspecialchars($row['nama_produk']) ?></div>
                        <div class="col-harga">Rp <?= number_format($row['harga'], 0, ',', '.') ?></div>
                        <div>
                            <span class="badge-stok <?= $stokRendah ? 'low' : '' ?>">
                                <?= htmlspecialchars($row['stok']) ?>
                            </span>
                        </div>
                        <div class="aksi">
                            <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn-edit">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_produk'] ?>"
                               class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="kosong">— belum ada data produk —</div>
            <?php endif; ?>
        </div>

        <footer class="foot">db_toko · tabel produk · diperbarui otomatis</footer>
    </div>
</body>
</html>