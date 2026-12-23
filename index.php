<?php 
require './config/function.php';
require './actions/cek.php';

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
                    <h2 class="mt-4">DATA BARANG</h2>
                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                                Tambah Barang
                            </button>
                            <a href="laporanbarang.php" class="btn btn-info">Cetak Laporan</a>
                        </div>
                        <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <!-- <th>Gambar</th> -->
                                            <th>Kategori</th>
                                            <th>Kode Barang</th>                                            
                                            <th>Nama Barang</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                           $ambilsemuadatastock = mysqli_query($conn, "SELECT stock.*, tbkategori.kategori FROM stock INNER JOIN tbkategori ON stock.kategori = tbkategori.id_kategori");
                                            $i = 1;
                                            while ($data=mysqli_fetch_array($ambilsemuadatastock)) { 
                                                $kategori = $data['kategori'];  
                                                $kd_barang = $data['kd_barang'];                                                                                               
                                                $namabarang = $data['namabarang'];  
                                                $jml = $data['jml'];
                                                $status = $data['status'];                           
                                                $idb = $data['idbarang'];              
                                        ?>  
                                        <!-- <tr> -->
                                            <td><?=$i++;?></td>
                                            <!-- <td></td> -->
                                            <td><?=$kategori;?></td>
                                            <td><?=$kd_barang;?></td>                                            
                                            <td>
                                            <?php 
                                            $gambar = !empty($data['gambar']) ? $data['gambar'] : 'uploads/default.jpg';      
                                            $base_url = 'http://localhost/sibarang/'; 
                                            $gambar_url = str_replace('C:\\xampp\\htdocs\\sibarang\\', $base_url, $gambar);
                                            $idbarang = htmlspecialchars($data['idbarang'], ENT_QUOTES, 'UTF-8');
                                            $namabarang = htmlspecialchars($data['namabarang'], ENT_QUOTES, 'UTF-8');
                                            ?>
                                            <a href="detail.php?id=<?= $idbarang; ?>">
                                                <?= $namabarang; ?>
                                            </a>
                                            </td>
                                            
                                            <td><?=$jml;?></td>
                                            <td><?=$status;?></td>
                                            
                                            <td class="btn-action">
                                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit<?= $idb; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapus<?= $idb; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            </td>
                                        </tr>
<!-- The Modal -->
<div class="modal" id="edit<?=$idb;?>">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Edit Barang</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form method="post" enctype="multipart/form-data">
        <!-- Modal body -->
        <div class="modal-body">                                                                
          <select name="kategori" class="form-control">
          <?php
            $ambilsemuadatanya = mysqli_query($conn, "SELECT * FROM tbkategori");
            while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
            $namabarangnya = $fetcharray['kategori'];
            $idbarangnya = $fetcharray['id_kategori']; 
           
          ?>
            <option value="<?=$idbarangnya;?>"><?=$namabarangnya;?></option>
          <?php } ?>
          </select><br>    
          <input type="text" name="kd_barang" placeholder="Kode Barang" value="<?=$kd_barang;?>" class="form-control" required><br>                                                            
          <input type="text" name="namabarang" placeholder="Nama Barang" value="<?=$namabarang;?>" class="form-control" required><br>
          <input type="file" name="gambar" class="form-control" value="<?=$gambar;?>" required><br>    
          <input type="text" name="jml" placeholder="Jumlah" value="<?=$jml;?>" class="form-control" required><br>
          <input type="text" name="status" placeholder="Status" value="<?=$status;?>" class="form-control" required><br>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
          <input type="hidden" name="idb" value="<?=$idb;?>">
          <button class="btn btn-success" type="submit" name="updatebarang">Edit</button>
      </form>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

                            <!-- The Modal -->
                            <div class="modal" id="hapus<?=$idb;?>">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h4 class="modal-title">Hapus Barang</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <form method="post">
                                            <!-- Modal body -->
                                            <div class="modal-body">
                                            <h4>Apakah anda ingin menghapus barang ini?</h4>
                                            </div>
                                                <input type="hidden" name="idb" value="<?=$idb;?>">
                                            <!-- Modal footer -->
                                            <div class="modal-footer">
                                                <button class="btn btn-success" type="submit"
                                                    name="hapusbarang">Hapus</button>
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
</body>
<!-- The Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Barang</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post" enctype="multipart/form-data">
             
            <!-- jQuery (dibutuhkan oleh DataTables) -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <!-- DataTables JS & CSS -->
            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
            <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
            <script>
                $(document).ready(function() {
                    // Inisialisasi DataTables dengan pencarian otomatis
                    var table = $('#dataTable').DataTable();

                    // Custom search box event
                    $('#searchBox').on('keyup', function() {
                        table.search(this.value).draw();
                    });
                });
            </script>

                <div class="modal-body">
                <select name="kategori" class="form-control">
                <option value="">Pilih Kategori Barang</option>
                        <?php
                        $ambilsemuadatanya = mysqli_query($conn, "select*from tbkategori");
                        while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                            $namabarangnya = $fetcharray['kategori'];
                            $idbarangnya = $fetcharray['id_kategori']; 
                        ?>

                        <option value="<?=$idbarangnya;?>"><?=$namabarangnya;?></option>

                        <?php
                        }
                        ?>
                    </select><br>    
                    <input type="text" name="kd_barang" placeholder="Kode Barang" class="form-control" required><br>                                       
                    <input type="text" name="namabarang" placeholder="Nama Barang" class="form-control" required><br>
                    <input type="file" name="gambar" class="form-control" required><br>
                    <input type="number" name="jml" placeholder="Jumlah" class="form-control" required><br>
                    <input type="text" name="status" placeholder="Status" class="form-control" required><br>     
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit" name="addnewbarang">Tambah</button>
            </form>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

    </div>
</div>
</div>
</html>