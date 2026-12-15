<?php 
require 'function.php';
require 'cek.php';
?>

<html>
<head>
    <title>Laporan Barang Masuk</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 20px;
        }

        /* Center the entire header content */
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Logo and text center alignment */
        .header .kop-surat {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .header .kop-surat img {
            width: 80px;
            margin-right: 10px; /* Spacing between image and text */
        }

        .header .kop-surat h3 {
            margin: 0;
            padding: 0;
            font-size: 24px;
            text-transform: uppercase;
        }

        .header .kop-surat p {
            margin: 0;
            padding: 0;
            font-size: 14px;
        }

        h2 {
            margin-top: 10px;
            font-size: 28px;
            font-weight: bold;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .table thead {
            background-color: #f8f9fa;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f2f2f2;
        }

        .signatures {
            width: 100%;
            margin-top: 50px;
        }

        .signatures .col {
            width: 50%;
            float: left;
            text-align: center;
        }

        .signatures .col p {
            margin: 0;
            padding: 0;
        }

        .clear {
            clear: both;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
        }

        /* Print Styles */
        @media print {
            /* Menyembunyikan semua kontrol DataTables saat proses cetak */
            .dataTables_filter,
            .dataTables_info,
            .dataTables_length,
            .dataTables_paginate {
                display: none;
            }

            /* Sembunyikan tombol-tombol di layar saat print */
            .mb-3, .btn, #printButton, #pdfButton, #excelButton {
                display: none;
            }

            .header, .footer {
                margin-bottom: 10px;
            }

            .table {
                margin-bottom: 10px;
            }

            .signatures {
                margin-top: 20px;
            }

            .footer {
                margin-top: 30px;
            }
        }

        /* Button styles */
        .btn {
            padding: 8px 20px;
            font-size: 14px;
            margin: 5px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
    </style>
</head>

<body>
    <!-- Kop Surat -->
    <div class="header">
        <div class="kop-surat">
        <img src="/sibarang/assets/pdm.png" alt="Logo">
            <div>
                <h3>RCBM</h3>
                <p>PLTU UBP Jeranjang</p>
            </div>
        </div>

        <h2>Laporan Barang Masuk</h2>
        <p><strong>Tanggal: <?php echo date("d-m-Y"); ?></strong></p>
    </div>

    <!-- Tabel Laporan -->
    <div class="mb-3">
        <button id="printButton" class="btn btn-primary">Print</button>
       
    </div>

    <!-- Tambahkan Dropdown untuk memilih jumlah baris -->
    <div class="mb-3">
        <label for="selectLength">Pilih jumlah baris yang ditampilkan:</label>
        <select id="selectLength" class="form-control w-auto">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
    </div>

    <table class="table" id="dataTable">
        <thead>
            <tr>
              
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $ambilsemuadatamasuk = mysqli_query($conn, "SELECT masuk.idmasuk, masuk.tanggal, masuk.tot, masuk.qty, masuk.hrgsatuan, 
              stock.idbarang, stock.satuan, stock.kd_barang, stock.namabarang, 
              tbkategori.kategori
              FROM masuk
              INNER JOIN tbkategori ON masuk.kategori = tbkategori.id_kategori
              INNER JOIN stock ON masuk.idbarang = stock.idbarang");

                $i = 1;
                while ($data=mysqli_fetch_array($ambilsemuadatamasuk)) {
                    $tanggal = $data['tanggal'];
                   
                    $kd_barang = $data['kd_barang'];
                    $namabarang = $data['namabarang'];
                    $satuan = $data['satuan'];
                    $qty = $data['qty'];
                   
            ?>
            <tr>                       
                <td><?php echo $tanggal;?></td>
               
                <td><?php echo $kd_barang;?></td>
                <td><?php echo $namabarang;?></td>
                <td><?php echo $satuan;?></td>
                <td><?php echo $qty;?></td>
              
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>

    <!-- Footer Tanda Tangan -->
    <div class="signatures">
        <div class="col">
            <p><strong>Bendahara</strong></p>
            <br><br><br>
            <p>_________________________</p>
        </div>
        <div class="col">
            <p><strong>Asman RCBM</strong></p>
            <br><br><br>
            <p>_________________________</p>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>ASSISTANT MANAGER RELIABILITY DAN SYSTEM OWNER JRJ OMU</p>
    </div>

    <script>
    $(document).ready(function () {
        // Inisialisasi DataTable dengan opsi tombol PDF dan Excel
        var table = $('.table').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: 'Cetak PDF',
                    className: 'd-none',
                    orientation: 'landscape',  // Bisa diubah menjadi 'portrait' jika diinginkan
                    pageSize: 'A4',
                    customize: function(doc) {
                        // Menambahkan gaya untuk PDF
                        doc.content[1].table.widths = ['10%', '20%', '20%', '20%', '20%', '10%', '10%', '10%'];
                        doc.styles = {
                            tableHeader: {
                                bold: true,
                                fontSize: 10,
                                color: 'black',
                                alignment: 'center',
                                fillColor: '#f8f9fa',
                            },
                            tableBody: {
                                fontSize: 10,
                                color: 'black',
                                alignment: 'center'
                            }
                        };
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: 'Cetak Excel',
                    className: 'd-none',
                    title: 'Laporan Stok Barang',
                    exportOptions: {
                        modifier: {
                            page: 'all'
                        }
                    },
                    customize: function(xlsx) {
                        // Menambahkan penyesuaian khusus jika diperlukan untuk Excel
                        var sheet = xlsx.xl.worksheets.sheet1;
                        $('row c', sheet).attr('s', '25'); // Mengatur lebar kolom Excel
                    }
                }
            ],
            pageLength: 10,
            lengthMenu: [ [10, 25, 50, 100], [10, 25, 50, 100] ]  // Pilihan jumlah baris
        });

        // Update jumlah baris yang ditampilkan berdasarkan pilihan pengguna
        $('#selectLength').on('change', function () {
            var length = $(this).val();
            table.page.len(length).draw();
        });

        // Trigger cetak PDF saat tombol PDF diklik
        $('#pdfButton').on('click', function() {
            table.button('.buttons-pdf').trigger();
        });

        // Trigger cetak Excel saat tombol Excel diklik
        $('#excelButton').on('click', function() {
            table.button('.buttons-excel').trigger();
        });

        // Fungsi untuk Print
        $('#printButton').on('click', function() {
            window.print();
        });
    });
    </script>

</body>
</html>
