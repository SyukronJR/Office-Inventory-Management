<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /sibarang/index.php');
    exit;
}

if (!function_exists('getDataKeluar')) {
    function getDataKeluar(?string $startDate = null, ?string $endDate = null): array {
        global $conn;

        $sql = "SELECT k.idkeluar, k.tanggal, kat.kategori, s.kd_barang, s.namabarang, k.qty, k.penerima
                FROM keluar k
                LEFT JOIN stock s ON k.idbarang = s.idbarang
                LEFT JOIN tbkategori kat ON s.kategori = kat.id_kategori";

        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($startDate)) {
            $conditions[] = "DATE(k.tanggal) >= ?";
            $params[] = $startDate;
            $types .= 's';
        }
        if (!empty($endDate)) {
            $conditions[] = "DATE(k.tanggal) <= ?";
            $params[] = $endDate;
            $types .= 's';
        }

        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY k.tanggal DESC, k.idkeluar DESC";

        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return [];
        }
        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (!$res) {
            return [];
        }

        $rows = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $rows[] = $row;
        }
        return $rows;
    }
}

$startDate = isset($_GET['startDate']) && $_GET['startDate'] !== '' ? $_GET['startDate'] : null;
$endDate   = isset($_GET['endDate']) && $_GET['endDate'] !== '' ? $_GET['endDate'] : null;
$data      = getDataKeluar($startDate, $endDate);

$currentPage = basename($_SERVER['PHP_SELF']);
$username    = htmlspecialchars((string) ($_SESSION['username'] ?? 'Admin'), ENT_QUOTES, 'UTF-8');

$kategoriList = [];
$qKategori = mysqli_query($conn, "SELECT id_kategori, kategori FROM tbkategori ORDER BY kategori ASC");
if ($qKategori) {
    while ($r = mysqli_fetch_assoc($qKategori)) {
        $kategoriList[] = $r;
    }
}

$stockList = [];
$qStock = mysqli_query($conn, "SELECT idbarang, namabarang FROM stock ORDER BY namabarang ASC");
if ($qStock) {
    while ($r = mysqli_fetch_assoc($qStock)) {
        $stockList[] = $r;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Sibarang | Barang Keluar (Admin)</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" />

  <style>
    :root {
      --bg-canvas: #f8f0e1;
      --surface: #fffdf9;
      --forest: #1f3b2d;
      --forest-dark: #13251c;
      --forest-hover: rgba(248, 240, 225, 0.12);
      --cream: #f8f0e1;
      --cream-muted: rgba(248, 240, 225, 0.75);
      --ink: #15221b;
      --ink-muted: #5c6b62;
      --border: #e5dac5;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      background: var(--bg-canvas);
      color: var(--ink);
      font-family: 'Inter', sans-serif;
    }

    .app-shell { display: flex; min-height: 100vh; }

    .sidebar {
      width: 260px;
      flex-shrink: 0;
      background: linear-gradient(175deg, var(--forest) 0%, var(--forest-dark) 100%);
      color: var(--cream);
      display: flex;
      flex-direction: column;
      padding: 24px 16px;
      position: sticky;
      top: 0;
      height: 100vh;
    }

    .brand-box {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 6px 10px 22px;
      border-bottom: 1px solid rgba(248, 240, 225, 0.14);
      margin-bottom: 18px;
    }

    .brand-badge {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: rgba(248, 240, 225, 0.14);
      display: grid;
      place-items: center;
      font-size: 1.05rem;
      color: var(--cream);
    }

    .brand-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.05rem;
      line-height: 1.15;
      margin: 0;
    }

    .brand-sub { font-size: 0.74rem; color: var(--cream-muted); }

    .nav-section {
      font-size: 0.7rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--cream-muted);
      padding: 14px 14px 6px;
      font-weight: 700;
    }

    .nav-menu { display: flex; flex-direction: column; gap: 4px; flex: 1; }

    .nav-item-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 14px;
      border-radius: 12px;
      color: var(--cream-muted);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      transition: background 0.18s ease, color 0.18s ease;
    }

    .nav-item-link:hover { background: var(--forest-hover); color: var(--cream); }
    .nav-item-link.active { background: var(--cream); color: var(--forest); font-weight: 700; }
    .nav-item-link i { width: 18px; text-align: center; }

    .logout-link {
      margin-top: auto;
      color: #fecaca;
      border: 1px solid rgba(254, 202, 202, 0.25);
    }

    .logout-link:hover { background: rgba(239, 68, 68, 0.18); color: #fff; }

    .main-area { flex: 1; min-width: 0; display: flex; flex-direction: column; }

    .topbar {
      background: rgba(255, 253, 249, 0.92);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
      padding: 14px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 20;
    }

    .topbar-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 1.05rem;
      margin: 0;
      color: var(--ink);
    }

    .user-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #efe6d4;
      color: var(--forest);
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 0.84rem;
      font-weight: 600;
    }

    .content-wrap { padding: 28px; max-width: 1280px; width: 100%; }

    .surface-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      box-shadow: 0 12px 30px rgba(19, 37, 28, 0.06);
      overflow: hidden;
    }

    .surface-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border);
    }

    .btn-forest {
      background: var(--forest);
      color: var(--cream);
      border: none;
      border-radius: 10px;
      padding: 8px 16px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-forest:hover { background: var(--forest-dark); color: var(--cream); }

    .table thead th {
      background: var(--forest) !important;
      color: var(--cream) !important;
      font-weight: 600;
      border-color: rgba(248, 240, 225, 0.16) !important;
      white-space: nowrap;
    }

    .table tbody tr:hover { background: #f5eee0; }

    .modal-header {
      background: var(--forest);
      color: var(--cream);
    }

    @media (max-width: 991.98px) {
      .sidebar { display: none; }
      .topbar { padding: 14px 18px; }
      .content-wrap { padding: 18px; }
    }
  </style>
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar">
      <div class="brand-box">
        <div class="brand-badge"><i class="fas fa-warehouse"></i></div>
        <div>
          <h1 class="brand-title">SIBARANG</h1>
          <div class="brand-sub">Admin Panel</div>
        </div>
      </div>

      <nav class="nav-menu">
        <div class="nav-section">Dashboard</div>
        <a class="nav-item-link <?= $currentPage === 'beranda.php' ? 'active' : '' ?>" href="beranda.php">
          <i class="fas fa-home"></i><span>Dashboard</span>
        </a>

        <div class="nav-section">Kelola Data Barang</div>
        <a class="nav-item-link <?= $currentPage === 'kategori.php' ? 'active' : '' ?>" href="kategori.php">
          <i class="fas fa-list"></i><span>Data Kategori</span>
        </a>
        <a class="nav-item-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
          <i class="fas fa-boxes"></i><span>Data Barang</span>
        </a>
        <a class="nav-item-link <?= $currentPage === 'masuk.php' ? 'active' : '' ?>" href="masuk.php">
          <i class="fas fa-arrow-down"></i><span>Barang Masuk</span>
        </a>
        <a class="nav-item-link <?= $currentPage === 'keluar.php' ? 'active' : '' ?>" href="keluar.php">
          <i class="fas fa-arrow-up"></i><span>Barang Keluar</span>
        </a>

        <div class="nav-section">Kelola Data User</div>
        <a class="nav-item-link <?= $currentPage === 'kelola_user.php' ? 'active' : '' ?>" href="kelola_user.php">
          <i class="fas fa-users-cog"></i><span>Kelola User</span>
        </a>

        <a class="nav-item-link logout-link" href="../../actions/logout.php">
          <i class="fas fa-sign-out-alt"></i><span>Logout</span>
        </a>
      </nav>
    </aside>

    <div class="main-area">
      <header class="topbar">
        <div class="d-flex align-items-center gap-3">
          <button class="btn btn-sm btn-outline-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fas fa-bars"></i>
          </button>
          <h2 class="topbar-title">Data Barang Keluar</h2>
        </div>
        <div class="user-pill">
          <i class="fas fa-user-shield"></i>
          <span><?= $username; ?></span>
        </div>
      </header>

      <main class="content-wrap">
        <div class="surface-card">
          <div class="surface-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h3 class="h5 fw-bold mb-0" style="color:var(--forest);">Riwayat Barang Keluar</h3>
              <button type="button" class="btn-forest" data-bs-toggle="modal" data-bs-target="#myModal">
                <i class="fas fa-plus"></i><span>Tambah Barang Keluar</span>
              </button>
            </div>

            <form method="GET" action="keluar.php" class="row g-3 align-items-end">
              <div class="col-md-3">
                <label for="startDate" class="form-label small fw-semibold mb-1">Tanggal Mulai</label>
                <input type="date" id="startDate" name="startDate" class="form-control" value="<?= htmlspecialchars((string) ($startDate ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-md-3">
                <label for="endDate" class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
                <input type="date" id="endDate" name="endDate" class="form-control" value="<?= htmlspecialchars((string) ($endDate ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn-forest">
                  <i class="fas fa-filter"></i><span>Filter</span>
                </button>
                <a href="keluar.php" class="btn btn-outline-secondary">Reset</a>
                <a href="laporanbrgkeluar.php" class="btn btn-outline-dark">
                  <i class="fas fa-print me-1"></i>Cetak Laporan
                </a>
              </div>
            </form>
          </div>

          <div class="p-4">
            <div class="table-responsive">
              <table class="table table-bordered align-middle text-center mb-0" id="dataTable" width="100%">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Kode Barang</th>
                    <th class="text-start">Nama Barang</th>
                    <th>Jumlah</th>
                    <th class="text-start">Penerima</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($data as $row): ?>
                    <tr>
                      <td><?= htmlspecialchars((string) ($row['tanggal'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?= htmlspecialchars((string) ($row['kategori'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><code><?= htmlspecialchars((string) ($row['kd_barang'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></code></td>
                      <td class="text-start"><?= htmlspecialchars((string) ($row['namabarang'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                      <td class="fw-semibold"><?= (int) ($row['qty'] ?? 0); ?></td>
                      <td class="text-start"><?= htmlspecialchars((string) ($row['penerima'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>

      <footer class="px-4 py-3 small text-center" style="color:var(--ink-muted);">
        Copyright &copy; Syukron | 2025
      </footer>
    </div>
  </div>

  <div class="offcanvas offcanvas-start text-white" id="mobileSidebar" style="background:#1f3b2d;width:260px;">
    <div class="offcanvas-header border-bottom border-light border-opacity-25">
      <h5 class="offcanvas-title fw-bold">SIBARANG</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
      <a class="nav-item-link" href="beranda.php"><i class="fas fa-home"></i><span>Dashboard</span></a>
      <a class="nav-item-link" href="kategori.php"><i class="fas fa-list"></i><span>Data Kategori</span></a>
      <a class="nav-item-link" href="index.php"><i class="fas fa-boxes"></i><span>Data Barang</span></a>
      <a class="nav-item-link" href="masuk.php"><i class="fas fa-arrow-down"></i><span>Barang Masuk</span></a>
      <a class="nav-item-link active" href="keluar.php"><i class="fas fa-arrow-up"></i><span>Barang Keluar</span></a>
      <a class="nav-item-link" href="kelola_user.php"><i class="fas fa-users-cog"></i><span>Kelola User</span></a>
      <a class="nav-item-link logout-link" href="../../actions/logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
  </div>

  <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title fs-5 fw-bold">Tambah Barang Keluar</h4>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="post" action="keluar.php" autocomplete="off">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label small fw-semibold">Tanggal</label>
              <input type="date" name="tanggal" class="form-control" required value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8'); ?>" readonly>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Kategori Barang</label>
              <select name="kategori" class="form-select" required>
                <option value="">Pilih Kategori Barang</option>
                <?php foreach ($kategoriList as $kat): ?>
                  <option value="<?= (int) $kat['id_kategori']; ?>">
                    <?= htmlspecialchars((string) $kat['kategori'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="idbarang_select" class="form-label small fw-semibold">Pilih Barang</label>
              <select name="idbarang_select" id="idbarang_select" class="form-select" onchange="fetchNamaBarang(this.value)" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($stockList as $st): ?>
                  <option value="<?= (int) $st['idbarang']; ?>">
                    <?= htmlspecialchars((string) $st['namabarang'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <input type="hidden" id="idbarang" name="idbarang">
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Kode Barang</label>
                <input type="text" id="kd_barang" name="kd_barang" placeholder="Kode Barang" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Barang</label>
                <input type="text" id="namabarang" name="namabarang" placeholder="Nama Barang" class="form-control" readonly>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Penerima</label>
              <input type="text" name="penerima" placeholder="Penerima" class="form-control" required>
            </div>

            <div class="mb-2">
              <label for="qty" class="form-label small fw-semibold">Jumlah</label>
              <input type="number" id="qty" name="qty" min="1" placeholder="Jumlah" class="form-control" required oninput="checkStok()">
              <div id="stokWarning" class="text-danger small mt-1"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            <button class="btn-forest" type="submit" name="barangkeluar" id="submitBtn">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(function () {
      $('#dataTable').DataTable({
        pageLength: 10,
        language: {
          search: 'Cari:',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
          zeroRecords: 'Belum ada data barang keluar',
          paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
      });
    });

    function fetchNamaBarang(idbarang) {
      if (!idbarang) {
        document.getElementById('idbarang').value = '';
        document.getElementById('namabarang').value = '';
        document.getElementById('kd_barang').value = '';
        checkStok();
        return;
      }

      fetch('../../actions/get_barang.php?idbarang=' + encodeURIComponent(idbarang))
        .then(function (res) { return res.json(); })
        .then(function (data) {
          document.getElementById('idbarang').value = data.idbarang ?? '';
          document.getElementById('namabarang').value = data.namabarang ?? '';
          document.getElementById('kd_barang').value = data.kd_barang ?? '';
          checkStok();
        })
        .catch(function () {});
    }

    function checkStok() {
      const idbarang = document.getElementById('idbarang').value;
      const qtyInput = document.getElementById('qty').value;
      const submitBtn = document.getElementById('submitBtn');
      const warning = document.getElementById('stokWarning');

      const qty = parseInt(qtyInput, 10);
      if (qtyInput !== '' && (Number.isNaN(qty) || qty <= 0)) {
        warning.textContent = 'Jumlah tidak valid!';
        submitBtn.disabled = true;
        return;
      }

      if (!idbarang || qtyInput === '') {
        warning.textContent = '';
        submitBtn.disabled = false;
        return;
      }

      fetch('../../actions/get_stok.php?idbarang=' + encodeURIComponent(idbarang))
        .then(function (res) { return res.json(); })
        .then(function (data) {
          const stokTersedia = parseInt(data.stok ?? data.stock ?? 0, 10);
          if (qty > stokTersedia) {
            warning.textContent = 'Stok tidak cukup! Stok tersedia: ' + stokTersedia;
            submitBtn.disabled = true;
          } else {
            warning.textContent = '';
            submitBtn.disabled = false;
          }
        })
        .catch(function () {
          warning.textContent = 'Terjadi kesalahan dalam pengecekan stok.';
          submitBtn.disabled = true;
        });
    }
  </script>
</body>
</html>