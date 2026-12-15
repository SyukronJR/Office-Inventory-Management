<?php 
require 'function.php';
require 'cek.php';

// Ambil data jumlah barang, barang masuk, dan barang keluar
$totalBarang = getTotalBarang();
$totalMasuk = getTotalMasuk();
$totalKeluar = getTotalKeluar();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sibarang - Mobile</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            background-image: url('assets/bg.jpg');
            background-position: center;
            background-attachment: fixed;
            margin: 10;
            padding: 10;
            min-height: 100vh;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: white;
            transition: 0.3s;
        }

        .dashboard-card i {
            font-size: 2rem;
        }

        .dashboard-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .offcanvas {
            background: #212529;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <button class="btn btn-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand mx-auto">Sibarang</span>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start text-white" id="mobileSidebar">
        <div class="offcanvas-header">
            <h5>Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <a class="nav-link text-white" href="beranda.php"><i class="fas fa-home"></i> Beranda</a>
            <a class="nav-link text-white" href="kategori.php"><i class="fas fa-list"></i> Data Kategori</a>
            <a class="nav-link text-white" href="index.php"><i class="fas fa-boxes"></i> Data Barang</a>
            <a class="nav-link text-white" href="masuk.php"><i class="fas fa-sign-in-alt"></i> Barang Masuk</a>
            <a class="nav-link text-white" href="keluar.php"><i class="fas fa-sign-out-alt"></i> Barang Keluar</a>
            <a class="nav-link text-white" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <main class="container text-center mt-4">
        <div class="row g-3">
            
            <div class="col-12">
                <div class="dashboard-card">
                    <i class="fas fa-box"> </i>
                    <h5>Total Barang</h5>
                    <h3><?= $totalBarang; ?></h3>
                </div>
            </div>
            <div class="col-6">
                <div class="dashboard-card">
                    <i class="fas fa-sign-in-alt"></i>
                    <h5>Barang Masuk</h5>
                    <h3><?= $totalMasuk; ?></h3>
                </div>
            </div>
            <div class="col-6">
                <div class="dashboard-card">
                    <i class="fas fa-sign-out-alt"></i>
                    <h5>Barang Keluar</h5>
                    <h3><?= $totalKeluar; ?></h3>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
