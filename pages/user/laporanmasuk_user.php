<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: /sibarang/index.php');
    exit;
}

$sqlMasuk = "SELECT
        masuk.idmasuk,
        masuk.tanggal,
        masuk.qty,
        stock.idbarang,
        stock.kd_barang,
        stock.namabarang,
        tbkategori.kategori
    FROM masuk
    LEFT JOIN tbkategori ON masuk.kategori = tbkategori.id_kategori
    LEFT JOIN stock ON masuk.idbarang = stock.idbarang
    ORDER BY masuk.tanggal DESC, masuk.idmasuk DESC";

$ambilsemuadatamasuk = mysqli_query($conn, $sqlMasuk);
$rowsMasuk = [];
if ($ambilsemuadatamasuk) {
    while ($row = mysqli_fetch_assoc($ambilsemuadatamasuk)) {
        $rowsMasuk[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sibarang | Laporan Barang Masuk</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css" />

  <style>
    :root {
      --bg-canvas: #f8f0e1;
      --surface: #fffdf9;
      --forest: #1f3b2d;
      --forest-dark: #13251c;
      --cream: #f8f0e1;
      --ink: #15221b;
      --ink-muted: #5c6b62;
      --border: #dfd3bc;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 28px;
      background: var(--bg-canvas);
      color: var(--ink);
      font-family: 'Inter', sans-serif;
      font-size: 14px;
    }

    .report-sheet {
      max-width: 1140px;
      margin: 0 auto;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 14px 34px rgba(19, 37, 28, 0.08);
    }

    .kop-surat {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      padding-bottom: 18px;
      border-bottom: 2px solid var(--forest);
      text-align: left;
    }

    .kop-surat img {
      width: 72px;
      height: 72px;
      object-fit: contain;
    }

    .kop-surat h3 {
      margin: 0;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.5rem;
      color: var(--forest);
      text-transform: uppercase;
    }

    .kop-surat p {
      margin: 2px 0 0;
      color: var(--ink-muted);
      font-size: 0.92rem;
    }

    .report-heading {
      text-align: center;
      margin: 22px 0 24px;
    }

    .report-heading h2 {
      margin: 0;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.45rem;
      color: var(--ink);
    }

    .report-heading p {
      margin: 6px 0 0;
      color: var(--ink-muted);
      font-weight: 600;
    }

    .toolbar-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
    }

    .btn-forest {
      background: var(--forest);
      border: 1px solid var(--forest);
      color: var(--cream);
      font-weight: 600;
      border-radius: 10px;
      padding: 8px 16px;
    }

    .btn-forest:hover {
      background: var(--forest-dark);
      border-color: var(--forest-dark);
      color: var(--cream);
    }

    .table thead th {
      background: var(--forest) !important;
      color: var(--cream) !important;
      border-color: rgba(248, 240, 225, 0.2) !important;
      text-align: center;
      white-space: nowrap;
    }

    .table tbody td {
      vertical-align: middle;
      text-align: center;
    }

    .signatures {
      display: flex;
      justify-content: space-between;
      gap: 24px;
      margin-top: 44px;
      text-align: center;
    }

    .signatures .col-sign {
      flex: 1;
    }

    .report-footer {
      text-align: center;
      margin-top: 32px;
      padding-top: 14px;
      border-top: 1px dashed var(--border);
      color: var(--ink-muted);
      font-size: 0.85rem;
    }

    @media print {
      body {
        background: #fff;
        padding: 0;
      }
      .report-sheet {
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
        max-width: 100%;
      }
      .no-print,
      .dataTables_filter,
      .dataTables_info,
      .dataTables_length,
      .dataTables_paginate,
      .dt-buttons {
        display: none !important;
      }
    }
  </style>
</head>
<body>
  <div class="report-sheet">
    <div class="kop-surat">
      
    </div>

    <div class="report-heading">
      <h2>Laporan Barang Masuk</h2>
      <p>Tanggal Cetak: <?= htmlspecialchars(date('d-m-Y'), ENT_QUOTES, 'UTF-8'); ?></p>
    </div>

    <div class="toolbar-row no-print">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <button id="printButton" type="button" class="btn btn-forest">
          <i class="fas fa-print mr-1"></i> Print
        </button>
        <button id="excelButton" type="button" class="btn btn-outline-success">
          <i class="fas fa-file-excel mr-1"></i> Excel
        </button>
        <button id="pdfButton" type="button" class="btn btn-outline-danger">
          <i class="fas fa-file-pdf mr-1"></i> PDF
        </button>
        <a href="masuk_user.php" class="btn btn-outline-secondary">
          <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
      </div>

      <div class="d-flex align-items-center">
        <label for="selectLength" class="mb-0 mr-2 text-muted small font-weight-bold">Tampilkan:</label>
        <select id="selectLength" class="form-control form-control-sm" style="width:90px;">
          <option value="10">10</option>
          <option value="25">25</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped mb-0" id="dataTable" width="100%">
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
          <?php foreach ($rowsMasuk as $data): ?>
            <tr>
              <td><?= htmlspecialchars((string) ($data['tanggal'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
              <td><code><?= htmlspecialchars((string) ($data['kd_barang'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></code></td>
              <td class="text-left"><?= htmlspecialchars((string) ($data['namabarang'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?= htmlspecialchars((string) ($data['satuan'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="font-weight-bold"><?= (int) ($data['qty'] ?? 0); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="signatures">
      <div class="col-sign">
        <p class="font-weight-bold mb-5">Bendahara</p>
        <p class="mb-0">_________________________</p>
      </div>
      <div class="col-sign">
        <p class="font-weight-bold mb-5">Asman RCBM</p>
        <p class="mb-0">_________________________</p>
      </div>
    </div>

    <div class="report-footer">
      ASSISTANT MANAGER RELIABILITY DAN SYSTEM OWNER JRJ OMU
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

  <script>
    $(function () {
      var table = $('#dataTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
          {
            extend: 'pdfHtml5',
            text: 'Cetak PDF',
            className: 'd-none',
            orientation: 'landscape',
            pageSize: 'A4',
            title: 'Laporan Barang Masuk',
            customize: function (doc) {
              doc.content[1].table.widths = ['15%', '20%', '35%', '15%', '15%'];
              doc.styles.tableHeader = {
                bold: true,
                fontSize: 10,
                color: '#f8f0e1',
                alignment: 'center',
                fillColor: '#1f3b2d'
              };
              doc.styles.tableBodyOdd = { alignment: 'center', fontSize: 9 };
              doc.styles.tableBodyEven = { alignment: 'center', fontSize: 9 };
            }
          },
          {
            extend: 'excelHtml5',
            text: 'Cetak Excel',
            className: 'd-none',
            title: 'Laporan Barang Masuk'
          }
        ],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
          search: 'Cari:',
          info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
          zeroRecords: 'Belum ada data barang masuk',
          paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
      });

      $('#selectLength').on('change', function () {
        table.page.len(parseInt(this.value, 10)).draw();
      });

      $('#pdfButton').on('click', function () {
        table.button('.buttons-pdf').trigger();
      });

      $('#excelButton').on('click', function () {
        table.button('.buttons-excel').trigger();
      });

      $('#printButton').on('click', function () {
        window.print();
      });
    });
  </script>
</body>
</html>