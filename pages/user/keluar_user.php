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
    /* Styling for enhanced table */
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
        <h3>Sistem Informasi Inventaris Barang Kantor.</h3>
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

        <div id="layoutSidenav_content">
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

                <!-- Bootstrap 5 JS -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

                <!-- Sidebar Toggle Script -->
                <script>
                    document.getElementById("sidebarToggle")?.addEventListener("click", function () {
                        document.body.classList.toggle("sb-sidenav-toggled");
                    });
                </script>
        </div>
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Data Barang Keluar</h1>
                    <div class="card mb-4">
                        <div class="card-header">
                           
                            <!--  -->
                            <form method="GET" action="keluar_user.php">
                              <label for="startDate">Start Date:</label>
                              <input type="date" id="startDate" name="startDate">
                              <label for="endDate">End Date:</label>
                              <input type="date" id="endDate" name="endDate">
                              <button type="submit" class="btn btn-primary">Filter</button>
                              <a href="laporanbrgkeluar.php" class="btn btn-info">Cetak Laporan</a>
                            </form>
                            <!--  -->
                            <?php
                              $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : null;
                              $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : null;
                              
                              $data = getDataKeluar($startDate, $endDate);
                              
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
                                            <th>Jumlah</th>
                                            <th>Penerima</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                              
                                    <?php
                                      foreach ($data as $row) {
                                        $tanggal = $row['tanggal'];
                                        $kategori = $row['kategori'];
                                        $kd_barang = $row['kd_barang'];
                                        $namabarang = $row['namabarang'];
                                        $qty = $row['qty'];                                                
                                        $penerima = $row['penerima'];
                                        $idkeluar = $row['idkeluar'];
                                      
                                    ?>
                                      <tr>
                                          <td><?=$tanggal;?></td>
                                          <td><?=$kategori;?></td>
                                          <td><?=$kd_barang;?></td>                 
                                          <td><?=$namabarang;?></td>
                                          <td><?=$qty;?></td>
                                          <td><?=$penerima;?></td>
                                      </tr>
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

        function checkStok() {
    var idbarang = document.getElementById('idbarang').value;
    var jumlahInput = document.getElementById('jmlkeluar').value;
    
    if (idbarang == "" || jumlahInput == "") {
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            var stok = data.stok;
            if (parseInt(jumlahInput) > parseInt(stok)) {
                document.getElementById('stokWarning').innerText = "Stok tidak cukup";
                // Disable submit button jika stok tidak cukup
                document.getElementById('submitBtn').disabled = true;
            } else {
                document.getElementById('stokWarning').innerText = "";
                // Enable submit button jika stok cukup
                document.getElementById('submitBtn').enable = false;
            }
        }
    };
    xhr.open("GET", "get_stok.php?idbarang=" + idbarang, true);
    xhr.send();
}

    </script>
</body>
<!-- The Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Barang Keluar</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post" autocomplete="off">
                <!-- Modal body -->
                <div class="modal-body">
                    <input type="date" name="tanggal" placeholder="Tanggal" class="form-control" required value="<?php echo date('Y-m-d'); ?>" readonly ><br>
                    <select name="kategori" class="form-control">
                        <option value="">Pilih Kategori Barang</option>
                        <?php
                        $ambilsemuadatanya = mysqli_query($conn, "SELECT * FROM tbkategori");
                        while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                            $kategori = $fetcharray['kategori'];
                            $id_kategori = $fetcharray['id_kategori'];
                        ?>
                        <option value="<?=$id_kategori;?>"><?=$kategori;?></option>
                        <?php } ?>
                    </select><br>
                    <input type="text" id="searchInput" onkeyup="searchBarang()" placeholder="Pilih barang..." class="form-control"><br>
                    <div id="namabarang"></div>
                    <input type="hidden" id="idbarang" name="idbarang">
                    <input type="text" id="kd_barang" name="kd_barang" placeholder="Kode Barang" class="form-control" required readonly><br>
                    <input type="text" id="satuan" name="satuan" placeholder="Satuan" class="form-control" required disabled><br>
                    <input type="text" name="penerima" placeholder="Penerima" class="form-control" required><br>
                    <input type="text" name="jmlkeluar" id="jmlkeluar" placeholder="Jumlah" class="form-control" required onkeyup="checkStok()"><br>
                    <span id="stokWarning" style="color: red;"></span><br>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit" name="barangkeluar">Submit</button>
            </form>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>
</div>
</html>
