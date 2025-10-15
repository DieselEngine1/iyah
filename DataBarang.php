<?php
// FILE: pendataan_barang.php
session_start();
include 'config.php'; // Koneksi ke database

// --- LOGIKA PROTEKSI SESI & LEVEL PHP ---
// Cek apakah user sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
// Cek level: HANYA Admin yang boleh akses
if ($_SESSION['level'] !== 'admin') {
    die("Akses ditolak! Halaman ini hanya untuk Admin.");
}

// Mengambil semua data barang dari database
$query_barang = "SELECT * FROM barang ORDER BY id_barang DESC";
$result_barang = mysqli_query($koneksi, $query_barang);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Master Barang - Admin</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: left;
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .btn-tambah {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn-tambah:hover {
            background-color: #1e7e34;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .btn-aksi {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }
        .btn-kembali {
            display: inline-block;
            background-color: #007bff;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin-bottom: 10px;
            
        }
        .btn-edit { background-color: #ffc107; }
        .btn-hapus { background-color: #dc3545; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <p><a href="dashboard.php" class="btn-kembali">Kembali ke Dashboard</a></p>
        <h2>Data Barang</h2>

        <a href="tambah_barang.php" class="btn-tambah">Tambah Produk Baru</a>
        
        <table>
            <thead>
                <tr>
                    <th class="text-center">No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Jual (Rp)</th>
                    <th>Stok</th>
                    <th>Tgl Input</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if (mysqli_num_rows($result_barang) > 0):
                    while($data = mysqli_fetch_assoc($result_barang)): 
                ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['kode_barang']); ?></td>
                    <td><?= htmlspecialchars($data['nama_barang']); ?></td>
                    <td>Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?></td>
                    <td><?= number_format($data['stok'], 0, ',', '.'); ?></td>
                    <td><?= date('d M Y H:i', strtotime($data['tgl_input'])); ?></td>
                    <td class="text-center">
                        <a href="edit_barang.php?id=<?= $data['id_barang']; ?>" class="btn-aksi btn-edit">Edit</a>
                        <a href="hapus_barang.php?id=<?= $data['id_barang']; ?>" class="btn-aksi btn-hapus" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                    </td>
                </tr>
                <?php 
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data barang di database.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>