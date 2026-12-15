<?php 
require 'function.php';
require 'cek.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Sibarang</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Custom Styles -->
    <link href="css/styles.css" rel="stylesheet" />
    
    <style>
        @media (max-width: 992px) {
            .sb-sidenav {
                display: none;
            }
            .container-fluid {
                padding: 10px;
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 20px;
                text-align: center;
            }
            .card {
                margin: 10px 0;
            }
        }

        @media (max-width: 992px) {
    .navbar {
        padding: 50px 20px;
         }
    }

    @media (max-width: 992px) {
    body {
        padding-top: 50px; /* Beri ruang agar navbar tidak menutupi konten */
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

        <div id="layoutSidenav_content">
            <!-- Sidebar (Mobile) -->
        <div class="offcanvas offcanvas-start bg-dark text-white" id="mobileSidebar">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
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
         <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar Toggle Script -->
<script>
    document.getElementById("sidebarToggle")?.addEventListener("click", function () {
        document.body.classList.toggle("sb-sidenav-toggled");
    });
</script>
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Data Kategori</h1>
                    <div class="card mb-4">
                        <div class="card-header">
                           <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Tambah Kategori
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Kode Kategori</th>
                                            <th>Kategori</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                       <?php
                                            $ambilsemuadatastock = mysqli_query($conn, "select*from tbkategori");
                                            while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                                                $kd_kategori = $data['kd_kategori'];
                                                $kategori = $data['kategori'];
                                                $idk = $data['id_kategori'];
                                                $keterangan = isset($data['keterangan']) ? $data['keterangan'] : '';
                                        ?>
                                        <tr>
                                            <td><?=$kd_kategori;?></td>
                                            <td><?=$kategori;?></td>
                                            <td><?= $keterangan; ?></td>
                                           
                                            <td class="btn-action">
                                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit<?= $idk; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus<?= $idk; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            </td>
                                        </tr>
                                       <!-- Aksi Edit Kategori -->
                                        <div class="modal" id="edit<?=$idk;?>">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">

                                                    <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Edit Kategori</h4>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <form method="post">
                                                        <!-- Modal body -->
                                                        <div class="modal-body">
                                                            <input type="text" name="kd_kategori"
                                                                value="<?=$kd_kategori;?>" class="form-control" required><br>
                                                            
                                                            <input type="text" name="kategori"
                                                                value="<?=$kategori;?>" class="form-control" required><br>

                                                            <!-- ✅ Tambahan baru -->
                                                            <input type="text" name="keterangan"
                                                                value="<?=$keterangan;?>" class="form-control"><br>
                                                        </div>

                                                        <!-- Modal footer -->
                                                        <div class="modal-footer">
                                                            <input type="hidden" name="idk" value="<?=$idk;?>">
                                                            <button class="btn btn-success" type="submit" name="updatekategori">Submit</button>
                                                    </form>
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                </div>

                                            </div>
                                        </div>

                            </div>

                                    <!-- Aksi Hapus Kategori -->
                                    <div class="modal" id="hapus<?=$idk;?>">
                                    <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h4 class="modal-title">Hapus Kategori</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <form method="post">
                                            <!-- Modal body -->
                                            <div class="modal-body">
                                            <h4>Apakah anda ingin menghapus barang ini?</h4>
                                            </div>
                                                <input type="hidden" name="idk" value="<?=$idk;?>">
                                            <!-- Modal footer -->
                                            <div class="modal-footer">
                                                <button class="btn btn-success" type="submit"
                                                    name="hapuskategori">Hapus</button>
                                        </form>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                                        <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Syukron | 2025</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/datatables-demo.js"></script>

   <script>
    document.addEventListener("DOMContentLoaded", function () {
        const kategoriInput = document.getElementById("kategoriInput");
        const kodeInput = document.getElementById("kdKategoriInput");

        if (kategoriInput && kodeInput) {
            kategoriInput.addEventListener("input", function () {
                const kategori = kategoriInput.value.trim().toLowerCase();
                let suffix = "";

                if (kategori.includes("elektronik")) {
                    suffix = "ELK";
                } else if (kategori.includes("perabot") || kategori.includes("kantor")) {
                    suffix = "FUR";
                } else if (kategori.includes("it") || kategori.includes("komputasi")) {
                    suffix = "ITK";
                } else {
                    suffix = kategori.substring(0, 3).toUpperCase();
                }

                kodeInput.value = "KTG-" + suffix;
            });
        }
    });
</script>


</body>
<!-- The Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Kategori</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post">
                <!-- Modal body -->
                <div class="modal-body">
                    <input type="text" id="kdKategoriInput" name="kd_kategori" placeholder="Kode Kategori" class="form-control" required><br>
                    <input type="text" id="kategoriInput" name="kategori" placeholder="Kategori" class="form-control" required><br>
                    <input type="text" name="keterangan" placeholder="Keterangan" class="form-control"><br>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit" name="addnewkategori">Submit</button>
            </form>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

    </div>
</div>
</div>

</html>