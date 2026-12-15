<?php
require 'function.php';
require 'cek.php';

// Periksa apakah ID barang diberikan di URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $idb = intval($_GET['id']); // Pastikan ID adalah angka untuk menghindari SQL Injection
    
    // Ambil data barang berdasarkan ID
    $query = mysqli_query($conn, "SELECT 
                                    stock.idbarang, 
                                    stock.kd_barang, 
                                    stock.namabarang, 
                                    stock.jml, 
                                    stock.status,
                                    stock.gambar, 
                                    tbkategori.kategori 
                                  FROM stock 
                                  INNER JOIN tbkategori ON stock.kategori = tbkategori.id_kategori 
                                  WHERE stock.idbarang = $idb");

    if ($data = mysqli_fetch_assoc($query)) { 
        
        $gambar = $data['gambar']; // Jika disimpan di database
        if (!empty($data['gambar']) && file_exists($gambar)) {
            $gambar = $gambar;
        } else {
            $gambar = 'uploads/default.jpg'; // Gambar default jika tidak ditemukan
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='barang_user.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID tidak ditemukan atau tidak valid!'); window.location='barang_user.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .card-title {
            font-weight: bold;
            color: #001f3f;
        }
        .btn-custom {
            background-color: #6c757d;
            color: white;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #495057;
        }
        img {
            border-radius: 10px;
            box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.2);
            max-width: 200px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="container text-center mt-5">
        <h2 class="card shadow-lg p-4 border-0">Detail Barang</h2>

        <div class="card shadow-lg p-4 border-0">
            <div class="card-body">
                <h5 class="card-title fw-bold">Nama Barang: <?= htmlspecialchars($data['namabarang']); ?></h5>
                <hr>
                <p class="card-text"><strong>Kategori:</strong> <?= htmlspecialchars($data['kategori']); ?></p>
                <p class="card-text"><strong>Kode Barang:</strong> <?= htmlspecialchars($data['kd_barang']); ?></p>
                
                <p class="card-text"><strong>Jumlah:</strong> <?= htmlspecialchars($data['jml']); ?></p>
                <p class="card-text"><strong>Status:</strong> <?= htmlspecialchars($data['status']); ?></p>
                
                <div class="d-flex justify-content-center">
                    <img src="<?= $gambar; ?>" alt="<?= htmlspecialchars($data['namabarang']); ?>" class="img-fluid mt-3 rounded shadow" style="max-width: 300px;">
                </div>
            </div>
            <a href="barang_user.php" class="btn shadow-lg btn-primary mb-3">Kembali</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
