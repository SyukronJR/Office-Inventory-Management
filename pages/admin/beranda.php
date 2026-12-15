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
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Sistem Informasi Stok Barang" />
    <meta name="author" content="RCBM" />
    <title>Sibarang</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Custom Styles -->
    <link href="css/styles.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">



    <style>
        body {
            background: linear-gradient(to right, #f5f7fa, #c3cfe2);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            background: linear-gradient(to right, #434343, #000000);
        }

       main {
            flex-grow: 1;
            padding-top: 50px;
            padding-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 220px; /* Atur sesuai kebutuhan */
        }


        .dashboard-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.1));
            backdrop-filter: blur(14px);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            color: #333;
            text-align: center;
            transition: 0.3s ease-in-out;
        }

        .dashboard-card:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .dashboard-card i {
            font-size: 2.5rem;
            margin-bottom: 12px;
            color: #006666;
        }

        .dashboard-card h5 {
            font-weight: 600;
            color: #333;
        }

        .dashboard-card h3 {
            font-weight: bold;
            color: #000;
        }

        @media (max-width: 768px) {
            .dashboard-card {
                width: 90% !important;
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 20px;
                text-align: center;
            }
        }

        .welcome-box {
            background: linear-gradient(to right, #dbeafe, #eef2ff);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }

        .dashboard-card {
            transition: all 0.3s ease-in-out;
            background: linear-gradient(135deg, #f3f4f6, #ffffff);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }


    </style>
</head>

<body class="sb-nav-fixed">
    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark">
        <button class="btn btn-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fas fa-bars"></i>
        </button>
        <h5 class="navbar-text text-white mx-auto">Sistem Informasi Inventaris Barang Kantor</h5>
    </nav>

    <!-- Sidebar (Desktop) -->
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="layoutSidenav_nav">
                <div class="sb-sidenav-menu p-3">
                    <div class="nav">

                        <div class="mb-2 text-white text-uppercase small">Dashboard</div>
                        <a class="nav-link <?= $currentPage == 'beranda.php' ? 'active' : '' ?>" href="beranda.php">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>

                        <div class="mt-4 mb-2 text-white text-uppercase small">Kelola Data Barang</div>
                        <a class="nav-link <?= $currentPage == 'kategori.php' ? 'active' : '' ?>" href="kategori.php">
                            <i class="fas fa-list me-2"></i> Data Kategori
                        </a>
                        <a class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>" href="index.php">
                            <i class="fas fa-boxes me-2"></i> Data Barang
                        </a>
                        <a class="nav-link <?= $currentPage == 'masuk.php' ? 'active' : '' ?>" href="masuk.php">
                            <i class="fas fa-sign-in-alt me-2"></i> Barang Masuk
                        </a>
                        <a class="nav-link <?= $currentPage == 'keluar.php' ? 'active' : '' ?>" href="keluar.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Barang Keluar
                        </a>
                        <div class="mt-4 mb-2 text-white text-uppercase small">Kelola Data User</div>
                        <a class="nav-link <?= $currentPage == 'kelola_user.php' ? 'active' : '' ?>" href="kelola_user.php">
                            <i class="fas fa-users-cog me-2"></i> Kelola User
                        </a>
                        <a class="nav-link <?= $currentPage == 'logout.php' ? 'active' : '' ?>" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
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
                <a class="nav-link text-white" href="beranda.php"><i class="fas fa-tachometer-alt"></i> Beranda</a>
                <a class="nav-link text-white" href="kategori.php"><i class="fas fa-tags"></i> Data Kategori</a>
                <a class="nav-link text-white" href="index.php"><i class="fas fa-boxes"></i> Data Barang</a>
                <a class="nav-link text-white" href="masuk.php"><i class="fas fa-arrow-down"></i> Barang Masuk</a>
                <a class="nav-link text-white" href="keluar.php"><i class="fas fa-arrow-up"></i> Barang Keluar</a>
                <a class="nav-link text-white" href="manajemen_admin.php"><i class="fas fa-user-cog"></i> Manajemen Admin</a>
                <a class="nav-link text-white" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

<main>
    <div class="container d-flex flex-column align-items-center justify-content-start" style="min-height: 80vh; padding-top: 50px;">

        <!-- Ucapan Selamat Datang -->
       <div class="welcome-box animate__animated animate__fadeIn" data-aos="zoom-in" data-aos-delay="200">
            <p id="clock" class="text-muted text-center"></p>
            <h2 class="fw-bold"> Selamat Datang di <span class="text-hijau">Sistem Inventaris Barang</span></h2>
            <p class="lead">Sistem Informasi Stok Barang  — Kelola data barang masuk dan keluar dengan mudah dan cepat.</p>
        </div>


        <!-- Kartu Statistik -->
        <div class="d-flex flex-wrap justify-content-center gap-5">
            <a href="index.php" class="text-decoration-none" data-aos="zoom-in" data-aos-delay="200">
                <div class="card dashboard-card text-dark text-center p-4" style="width: 320px; height: 150px;">
                    <i class="fas fa-boxes"></i>
                    <h5 class="mt-2">Total Barang</h5>
                    <h4 class="fw-bold"><?= $totalBarang; ?></h4>
                </div>
            </a>
            <a href="masuk.php" class="text-decoration-none" data-aos="zoom-in" data-aos-delay="200">
                <div class="card dashboard-card text-dark text-center p-4" style="width: 320px; height: 150px;">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    <h5 class="mt-2">Barang Masuk</h5>
                    <h4 class="fw-bold"><?= $totalMasuk; ?></h4>
                </div>
            </a>
            <a href="keluar.php" class="text-decoration-none" data-aos="zoom-in" data-aos-delay="200">
                <div class="card dashboard-card text-dark text-center p-4" style="width: 320px; height: 150px;">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    <h5 class="mt-2">Barang Keluar</h5>
                    <h4 class="fw-bold"><?= $totalKeluar; ?></h4>
                </div>
            </a>
        </div>

    </div>
</main>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        setInterval(() => {
            const now = new Date();
            document.getElementById("clock").innerText = now.toLocaleTimeString();
        }, 1000);
    </script>

</body>

</html>
