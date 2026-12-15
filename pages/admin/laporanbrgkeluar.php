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
                /* Base reset & body */
        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 20px;
            background-color: #f5f7fa;
            color: #333;

        }

        /* Header Section */
        .header {
            text-align: center;
            padding-bottom: 20px;
            margin-bottom: 30px;
            border-bottom: 2px solid #dee2e6;
            background-color: #fff;
            border-radius: 8px;
            padding: 30px 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .kop-surat {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .kop-surat img {
            width: 70px;
        }

        .kop-surat h3 {
            font-size: 24px;
            margin: 0;
            font-weight: 700;
        }

        .kop-surat p {
            margin: 0;
            font-size: 14px;
            color: #555;
        }

        h2 {
            font-size: 28px;
            margin-top: 20px;
        }

        /* Buttons */
        .btn {
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .btn:focus {
            outline: none;
        }

        .btn-primary {
            background-color: #4e73df;
            color: white;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
        }

        .btn-danger {
            background-color: #e74a3b;
            color: white;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-success {
            background-color: #1cc88a;
            color: white;
        }
        .btn-success:hover {
            background-color: #17a673;
        }

        /* Table Modern Look */
        .table {
            width: 100%;
            margin-top: 20px;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #dee2e6;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .table th {
            background-color: #f1f3f5;
            font-weight: 600;
            color: #495057;
        }

        .table th, .table td {
            padding: 12px 15px;
            text-align: center;
            vertical-align: middle;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        .table tbody tr:hover {
            background-color: #e9ecef;
        }

        /* Select Dropdown */
        #selectLength {
            padding: 6px 12px;
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        /* Footer and Signature */
        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }

        .signatures .col {
            width: 45%;
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            color: #666;
        }

        /* Print-specific style */
        @media print {
            .btn, .mb-3, #selectLength, .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate {
                display: none !important;
            }

            .header, .footer {
                background-color: white;
                box-shadow: none;
            }
        }

    </style>
</head>

<body>
    <!-- Kop Surat -->
    <div class="header">
        <h2>Laporan Barang Keluar</h2>
        <p><strong>Tanggal: <?php echo date("d-m-Y"); ?></strong></p>
    </div>

    <!-- Tabel Laporan -->
    <div class="mb-3">
        <button id="printButton" class="btn btn-primary">Print</button>
        <button id="pdfButton" class="btn btn-danger">Download PDF</button>
        <button id="excelButton" class="btn btn-success">Download Excel</button>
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
                <th>Kategori</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Penerima</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $ambilsemuadatamasuk = mysqli_query($conn, "SELECT keluar.idkeluar, keluar.tanggal, keluar.penerima, keluar.qty,
              stock.idbarang, stock.kd_barang, stock.namabarang, 
              tbkategori.kategori
              FROM keluar
              INNER JOIN tbkategori ON keluar.kategori = tbkategori.id_kategori
              INNER JOIN stock ON keluar.idbarang = stock.idbarang");

                $i = 1;
                while ($data=mysqli_fetch_array($ambilsemuadatamasuk)) {
                    $tanggal = $data['tanggal'];
                    $kategori = $data['kategori'];
                    $kd_barang = $data['kd_barang'];
                    $namabarang = $data['namabarang'];
                    $jmlkeluar = $data['qty'];
                    $penerima = $data['penerima'];
                   
            ?>
            <tr>                       
                <td><?php echo $tanggal;?></td>
               
                <td><?php echo $kategori;?></td>
                <td><?php echo $kd_barang;?></td>
                <td><?php echo $namabarang;?></td>
                <td><?php echo $jmlkeluar;?></td>
                <td><?php echo $penerima;?></td>
              
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>

       <!-- Footer Tanda Tangan -->
    <div class="signatures">
        <div class="col">
            <p><strong>Pengelola Barang</strong></p>
            <br><br><br>
            <p>_________________________</p>
        </div>
        <div class="col">
            <p><strong>Assistant Manager Operasional</strong></p>
            <br><br><br>
            <p>_________________________</p>
        </div>
        <div class="clear"></div>
    </div>
    <!-- Footer -->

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
