<?php
require 'function.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM login");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Admin</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Custom Styles -->
    <link href="css/styles.css" rel="stylesheet" />

    <style>
        .table thead {
            background-color: #343a40;
            color: white;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        .table tbody tr:hover {
            background-color: #dee2e6;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        .btn-action {
            display: flex;
            gap: 5px;
        }

        #layoutSidenav {
            display: flex;
        }

        #layoutSidenav_nav {
            width: 250px;
            flex-shrink: 0;
        }

        #layoutSidenav_content {
            flex-grow: 1;
            padding: 20px;
        }

        @media (max-width: 992px) {
            body {
                padding-top: 50px;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <button class="btn btn-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fas fa-bars"></i>
        </button>
        <h5 class="navbar-text text-white mx-auto">Sistem Informasi Inventaris Barang Kantor</h5>
    </nav>

    <!-- Layout wrapper -->
    <div id="layoutSidenav">
        <!-- Sidebar (Desktop) -->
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

        <!-- Konten Utama -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid mt-4">
                    <h2>KELOLA USER</h2>
                    <!-- <a href="tambah_admin.php" class="btn btn-primary mb-3">Tambah Admin</a> -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID User</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['iduser']) ?></td>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['role']) ?></td>
                                    <td>
                                        <a href="edit_admin.php?id=<?= $row['iduser'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus_admin.php?id=<?= $row['iduser'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus admin ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
