<?php 
require 'function.php';
require 'cek.php';

?>
<html>

<head>
    <title>Stok Barang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js">
    </script>
</head>

<body>
    <div class="container">
        <h2>Laporan Barang Masuk</h2>
<button style="background-color: red; color: white; padding: 5px 20px; border: none; border-radius: 5px;">
    <a href="masuk.php" style="text-decoration: none; color: white;">Keluar</a>
</button>

        <!--  -->
        <form method="GET" action="laporanbrgmasuk.php">
          <label for="startDate">Start Date:</label>
          <input type="date" id="startDate" name="startDate">
          <label for="endDate">End Date:</label>
          <input type="date" id="endDate" name="endDate">
          <button type="submit">Filter</button>
        </form>
        <!--  -->
        <div class="data-tables datatable-dark">
            <table class="table table-bordered" id="mauexport" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>   
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : null;
                    $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : null;
                    
                    $data = getDataMasuk($startDate, $endDate);

                    foreach ($data as $row) {
                        $i = 1;
                        $tanggal = $row['tanggal'];
                        $kategori = $row['kategori'];
                        $kd_barang = $row['kd_barang'];
                        $namabarang = $row['namabarang'];
                       
                        $qty = $row['qty'];
                        $hrgsatuan = $row['hrgsatuan'];
                        $tot = $row['tot'];
                    ?>
                    <tr>
                        <td><?=$i++;?></td>
                        <td><?php echo $tanggal;?></td>
                        <td><?php echo $kategori;?></td>
                        <td><?php echo $kd_barang;?></td>
                        <td><?php echo $namabarang;?></td>
                        
                        <td><?php echo $qty;?></td>
                        <td><?php echo $hrgsatuan;?></td>
                        <td><?php echo $tot;?></td>
                    </tr>
        </div>
    </div>
    <?php } ?>
    </tbody>
    </table>

    </div>
    </div>
    <script>
        $(document).ready(function () {
            $('#mauexport').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel', 'pdf', 'print'
                ]
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>


    
</body>

</html>

