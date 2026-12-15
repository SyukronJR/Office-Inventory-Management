<?php 
require 'function.php';
require 'cek.php';

// Ambil data jumlah barang, barang masuk, dan barang keluar
$totalBarang = getTotalBarang();
$totalMasuk = getTotalMasuk();
$totalKeluar = getTotalKeluar();

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sibarang | Beranda</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Custom Styles -->
    <link href="css/styles.css" rel="stylesheet" />
    
    <style>
        body {
            background: linear-gradient(to right, #e0f2fe, #f0f9ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .sb-topnav {
            background-color: #1e293b !important;
        }

        .sb-sidenav {
            background-color: #1e293b;
            min-height: 100vh;
        }

        .sb-sidenav .nav-link {
            color: #fff;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .sb-sidenav .nav-link:hover {
            background-color: #334155;
            border-radius: 8px;
        }

        .sb-sidenav .nav-link.active {
            background-color: #475569;
            font-weight: 600;
            border-left: 4px solid #0ea5e9;
        }

        .sb-sidenav .nav-link i {
            width: 20px;
        }

        .main-content {
            padding: 30px;
        }

        .welcome-card {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }

        .welcome-card h2 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1e293b;
        }

        .footer {
            padding: 15px;
            background-color: #e2e8f0;
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .welcome-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Sidebar Toggle Button (Mobile) -->
        <button class="btn btn-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Judul Sistem dengan Ikon -->
        <h5 class="navbar-text text-white mx-auto">
            <i class="fas fa-warehouse me-2"></i> Sistem Informasi Inventaris Barang Kantor.
        </h5>
    </nav>


    <!-- Sidebar (Desktop) -->
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav" class="d-lg-block d-none">
            <nav class="sb-sidenav accordion" id="sidenavAccordion" style="background-color: #1e293b; min-height: 100vh;">
                <div class="sb-sidenav-menu">
                    <div class="nav flex-column px-3 pt-4">
                        <a class="nav-link text-white mb-2 d-flex align-items-center gap-2" href="beranda_user.php" style="transition: 0.3s;">
                            <i class="fas fa-home"></i><span>Beranda</span>
                        </a>
                        <a class="nav-link text-white mb-2 d-flex align-items-center gap-2" href="barang_user.php" style="transition: 0.3s;">
                            <i class="fas fa-boxes"></i><span>Data Barang</span>
                        </a>
                        <a class="nav-link text-white mb-2 d-flex align-items-center gap-2" href="masuk_user.php" style="transition: 0.3s;">
                            <i class="fas fa-sign-in-alt"></i><span>Barang Masuk</span>
                        </a>
                        <a class="nav-link text-white mb-2 d-flex align-items-center gap-2" href="keluar_user.php" style="transition: 0.3s;">
                            <i class="fas fa-sign-out-alt"></i><span>Barang Keluar</span>
                        </a>
                        <hr class="bg-secondary">
                        <a class="nav-link text-danger mt-2 d-flex align-items-center gap-2" href="logout.php" style="transition: 0.3s;">
                            <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Sidebar (Mobile) -->
        <div class="offcanvas offcanvas-start bg-dark text-white" id="mobileSidebar">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <a class="nav-link text-white" href="beranda_user.php"><i class="fas fa-home"></i> Beranda</a>
                
                <a class="nav-link text-white" href="barang_user.php"><i class="fas fa-boxes"></i> Data Barang</a>
                <a class="nav-link text-white" href="masuk_user.php"><i class="fas fa-sign-in-alt"></i> Barang Masuk</a>
                <a class="nav-link text-white" href="keluar_user.php"><i class="fas fa-sign-out-alt"></i> Barang Keluar</a>
                <a class="nav-link text-white" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

         <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main class="main-content">
                <div class="container-fluid">
                    <div class="welcome-card">
                        <h2>Selamat Datang di Sistem Inventaris Barang</h2>
                        <p>Sistem Informasi Stok Barang — Kelola data barang masuk dan keluar dengan mudah dan cepat</p>
                    </div>
                </div>
                <!--  Statistik Ringkas -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <i class="fas fa-box fa-2x text-primary mb-2"></i>
                                <h5>Total Barang</h5>
                               <h4><?= $totalBarang; ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <i class="fas fa-arrow-down fa-2x text-success mb-2"></i>
                                <h5>Barang Masuk</h5>
                                <h4><?= $totalMasuk; ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <i class="fas fa-arrow-up fa-2x text-danger mb-2"></i>
                                <h5>Barang Keluar</h5>
                                <h4><?= $totalKeluar; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Statistik -->
                
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        document.getElementById("sidebarToggle")?.addEventListener("click", function () {
            document.body.classList.toggle("sb-sidenav-toggled");
        });
    </script>
</body>
</html>
