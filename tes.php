<?php 
require 'function.php';
require 'cek.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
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

        <h5 class="navbar-text text-white mx-auto">Sistem Informasi Stok Barang RCBM</h5>
    </nav>

    <!-- Sidebar (Desktop) -->
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav" class="d-lg-block d-none">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                   <a class="nav-link" href="beranda.php"><i class="fas fa-tachometer-alt"></i> Beranda</a>
                    <a class="nav-link" href="kategori.php"><i class="fas fa-tags"></i> Data Kategori</a>
                    <a class="nav-link" href="index.php"><i class="fas fa-boxes"></i> Data Barang</a>
                    <a class="nav-link" href="masuk.php"><i class="fas fa-arrow-down"></i> Barang Masuk</a>
                    <a class="nav-link" href="keluar.php"><i class="fas fa-arrow-up"></i> Barang Keluar</a>
                    <a class="nav-link" href="manajemen_admin.php"><i class="fas fa-user-cog"></i> Manajemen Admin</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </nav>
        </div>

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

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Data Barang Masuk</h1>
                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#myModal">
                                Tambah Barang Masuk
                            </button>
                            <!-- Date Filter Form -->
                            <form method="GET" action="masuk.php">
                              <label for="startDate">Start Date:</label>
                              <input type="date" id="startDate" name="startDate">
                              <label for="endDate">End Date:</label>
                              <input type="date" id="endDate" name="endDate">
                              <button type="submit" class="btn btn-primary">Filter</button>
                            </form>
                            <!--  -->
                            <?php
                              $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : null;
                              $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : null;
                              
                              $data = getDataMasuk($startDate, $endDate);
                            ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Kategori</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Satuan</th>
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($data as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                            <td><?= htmlspecialchars($row['kategori']); ?></td>
                                            <td><?= htmlspecialchars($row['kd_barang']); ?></td>
                                            <td><?= htmlspecialchars($row['namabarang']); ?></td>
                                            <td><?= htmlspecialchars($row['satuan']); ?></td>
                                            <td><?= htmlspecialchars($row['qty']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <br>
                                <a href="laporanmasuk.php" class="btn btn-info">Cetak Laporan</a>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; RCBM | Engineering | 2025</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
    <script>
        function searchBarang() {
            var input = document.getElementById('searchInput').value;
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'search_barang.php?query=' + input, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById('namabarang').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        function selectBarang(idbarang, value) {
            document.getElementById('searchInput').value = value;
            document.getElementById('namabarang').innerHTML = '';
            fetchNamaBarang(idbarang);
        }

        function fetchNamaBarang(idbarang) {
            if (idbarang == "") {
                document.getElementById("idbarang").value = "";
                document.getElementById("namabarang").value = "";
                document.getElementById("kd_barang").value = "";
                document.getElementById("satuan").value = "";
                return;
            }
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var data = JSON.parse(this.responseText);
                    document.getElementById("idbarang").value = data.idbarang;
                    document.getElementById("namabarang").value = data.namabarang;
                    document.getElementById("kd_barang").value = data.kd_barang;
                    document.getElementById("satuan").value = data.satuan;
                }
            };
            xhr.open("GET", "get_barang.php?idbarang=" + idbarang, true);
            xhr.send();
        }

        function calculateTotal() {
            var qty = document.getElementById('qty').value;
            var hrgsatuan = document.getElementById('hrgsatuan').value;
            var tot = parseFloat(qty) * parseFloat(hrgsatuan);
            document.getElementById('tot').value = tot;
        }
    </script>
</body>
<!-- The Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Barang Masuk</h4>
                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
            </div>
            <form method="post" action="function.php" autocomplete="off">
                <!-- Modal body -->
                <div class="modal-body">
                    <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d'); ?>" readonly><br>

                    <select name="kategori" class="form-control" required>
                        <option value="">Pilih Kategori Barang</option>
                        <?php
                        $tbKategoriDatas = mysqli_query($conn, "SELECT * FROM tbkategori");
                        while($fetcharray = mysqli_fetch_array($tbKategoriDatas)){
                            $kategori = $fetcharray['kategori'];
                            $id_kategori = $fetcharray['id_kategori'];
                        ?>
                        <option value="<?= htmlspecialchars($id_kategori); ?>"><?= htmlspecialchars($kategori); ?></option>
                        <?php } ?>
                    </select><br>

                    <input type="text" id="searchInput" onkeyup="searchBarang()" placeholder="Pilih barang..." class="form-control"><br>
                    <div id="namabarang"></div>
                    <input type="hidden" id="idbarang" name="idbarang">
                    <input type="text" id="kd_barang" name="kd_barang" placeholder="Kode Barang" class="form-control" required readonly><br>
                    <input type="text" id="satuan" name="satuan" placeholder="Satuan" class="form-control" required readonly><br>
                    <input type="number" id="qty" name="qty" placeholder="Jumlah" class="form-control" required oninput="calculateTotal()"><br>
                    
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit" name="barangmasuk">Submit</button>
            </form>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>
</div>
</html>


<?php 
require 'function.php';
require 'cek.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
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

        <h5 class="navbar-text text-white mx-auto">Sistem Informasi Stok Barang RCBM</h5>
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

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Data Barang Masuk</h1>
                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#myModal">
                                Tambah Barang Masuk
                            </button>
                            <!-- Date Filter Form -->
                            <form method="GET" action="masuk.php">
                              <label for="startDate">Start Date:</label>
                              <input type="date" id="startDate" name="startDate">
                              <label for="endDate">End Date:</label>
                              <input type="date" id="endDate" name="endDate">
                              <button type="submit" class="btn btn-primary">Filter</button>
                               <a href="laporanmasuk.php" class="btn btn-info">Cetak Laporan</a>
                            </form>
                             
                            <!--  -->
                            <?php
                              $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : null;
                              $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : null;
                              
                              $data = getDataMasuk($startDate, $endDate);
                            ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Kategori</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <!-- <th>Satuan</th> -->
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($data as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                            <td><?= htmlspecialchars($row['kategori']); ?></td>
                                            <td><?= htmlspecialchars($row['kd_barang']); ?></td>
                                            <td><?= htmlspecialchars($row['namabarang']); ?></td>
                                            
                                            <td><?= htmlspecialchars($row['qty']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
    <script>
        function searchBarang() {
            var input = document.getElementById('searchInput').value;
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'search_barang.php?query=' + input, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById('namabarang').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        function selectBarang(idbarang, value) {
            document.getElementById('searchInput').value = value;
            document.getElementById('namabarang').innerHTML = '';
            fetchNamaBarang(idbarang);
        }

        function fetchNamaBarang(idbarang) {
            if (idbarang == "") {
                document.getElementById("idbarang").value = "";
                document.getElementById("namabarang").value = "";
                document.getElementById("kd_barang").value = "";
               
                return;
            }
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var data = JSON.parse(this.responseText);
                    document.getElementById("idbarang").value = data.idbarang;
                    document.getElementById("namabarang").value = data.namabarang;
                    document.getElementById("kd_barang").value = data.kd_barang;
                   
                }
            };
            xhr.open("GET", "get_barang.php?idbarang=" + idbarang, true);
            xhr.send();
        }

        function calculateTotal() {
            var qty = document.getElementById('qty').value;
            var hrgsatuan = document.getElementById('hrgsatuan').value;
            var tot = parseFloat(qty) * parseFloat(hrgsatuan);
            document.getElementById('tot').value = tot;
        }
    </script>
</body>
<!-- The Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Barang Masuk</h4>
                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
            </div>
            <form method="post" action="function.php" autocomplete="off">
                <!-- Modal body -->
                <div class="modal-body">
                    <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d'); ?>" readonly><br>

                    <select name="kategori" class="form-control" required>
                        <option value="">Pilih Kategori Barang</option>
                        <?php
                        $tbKategoriDatas = mysqli_query($conn, "SELECT * FROM tbkategori");
                        while($fetcharray = mysqli_fetch_array($tbKategoriDatas)){
                            $kategori = $fetcharray['kategori'];
                            $id_kategori = $fetcharray['id_kategori'];
                        ?>
                        <option value="<?= htmlspecialchars($id_kategori); ?>"><?= htmlspecialchars($kategori); ?></option>
                        <?php } ?>
                    </select><br>

                    <input type="text" id="searchInput" onkeyup="searchBarang()" placeholder="Pilih barang..." class="form-control"><br>
                    <div id="namabarang"></div>
                    <input type="hidden" id="idbarang" name="idbarang">
                    <input type="text" id="kd_barang" name="kd_barang" placeholder="Kode Barang" class="form-control"><br>
                   
                    <input type="number" id="qty" name="qty" placeholder="Jumlah" class="form-control" required oninput="calculateTotal()"><br>
                    
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit" name="barangmasuk">Submit</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</html>
