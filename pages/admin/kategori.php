<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /sibarang/index.php');
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
$username    = htmlspecialchars((string) ($_SESSION['username'] ?? 'Admin'), ENT_QUOTES, 'UTF-8');

$kategoriRows = [];
$ambilsemuadatastock = mysqli_query($conn, 'SELECT * FROM tbkategori ORDER BY id_kategori DESC');
if ($ambilsemuadatastock) {
    while ($row = mysqli_fetch_assoc($ambilsemuadatastock)) {
        $kategoriRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Sibarang | Data Kategori (Admin)</title>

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
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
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
          <h2 class="topbar-title">Data Kategori</h2>
        </div>
        <div class="user-pill">
          <i class="fas fa-user-shield"></i>
          <span><?= $username; ?></span>
        </div>
      </header>

      <main class="content-wrap">
        <div class="surface-card">
          <div class="surface-header">
            <h3 class="h5 fw-bold mb-0" style="color:var(--forest);">Daftar Kategori Barang</h3>
            <button type="button" class="btn-forest" data-bs-toggle="modal" data-bs-target="#myModal">
              <i class="fas fa-plus"></i><span>Tambah Kategori</span>
            </button>
          </div>

          <div class="p-4">
            <div class="table-responsive">
              <table class="table table-bordered align-middle text-center mb-0" id="dataTable" width="100%">
                <thead>
                  <tr>
                    <th>Kode Kategori</th>
                    <th class="text-start">Kategori</th>
                    <th class="text-start">Keterangan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($kategoriRows as $data): ?>
                    <?php
                      $idk        = (int) ($data['id_kategori'] ?? 0);
                      $kdKat      = htmlspecialchars((string) ($data['kd_kategori'] ?? ''), ENT_QUOTES, 'UTF-8');
                      $kat        = htmlspecialchars((string) ($data['kategori'] ?? ''), ENT_QUOTES, 'UTF-8');
                      $keterangan = htmlspecialchars((string) ($data['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8');
                    ?>
                    <tr>
                      <td><code><?= $kdKat; ?></code></td>
                      <td class="text-start fw-semibold"><?= $kat; ?></td>
                      <td class="text-start"><?= $keterangan !== '' ? $keterangan : '-'; ?></td>
                      <td>
                        <div class="d-inline-flex gap-1">
                          <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $idk; ?>">
                            <i class="fas fa-edit"></i>
                          </button>
                          <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus<?= $idk; ?>">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      </td>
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

  <?php foreach ($kategoriRows as $data): ?>
    <?php
      $idk        = (int) ($data['id_kategori'] ?? 0);
      $kdKat      = htmlspecialchars((string) ($data['kd_kategori'] ?? ''), ENT_QUOTES, 'UTF-8');
      $kat        = htmlspecialchars((string) ($data['kategori'] ?? ''), ENT_QUOTES, 'UTF-8');
      $keterangan = htmlspecialchars((string) ($data['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8');
    ?>
    <div class="modal fade" id="edit<?= $idk; ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title fs-5 fw-bold">Edit Kategori</h4>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <form method="post" action="kategori.php">
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label small fw-semibold">Kode Kategori</label>
                <input type="text" name="kd_kategori" value="<?= $kdKat; ?>" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Kategori</label>
                <input type="text" name="kategori" value="<?= $kat; ?>" class="form-control" required>
              </div>
              <div class="mb-2">
                <label class="form-label small fw-semibold">Keterangan</label>
                <input type="text" name="keterangan" value="<?= $keterangan; ?>" class="form-control">
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" name="idk" value="<?= $idk; ?>">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
              <button class="btn-forest" type="submit" name="updatekategori">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="hapus<?= $idk; ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title fs-5 fw-bold">Hapus Kategori</h4>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <form method="post" action="kategori.php">
            <div class="modal-body">
              <p class="mb-0">Apakah Anda yakin ingin menghapus kategori <strong><?= $kat; ?></strong>?</p>
            </div>
            <div class="modal-footer">
              <input type="hidden" name="idk" value="<?= $idk; ?>">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
              <button class="btn btn-danger" type="submit" name="hapuskategori">Hapus</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title fs-5 fw-bold">Tambah Kategori</h4>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="post" action="kategori.php" autocomplete="off">
          <div class="modal-body">
            <div class="mb-3">
              <label for="kategoriInput" class="form-label small fw-semibold">Kategori</label>
              <input type="text" id="kategoriInput" name="kategori" placeholder="Kategori" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="kdKategoriInput" class="form-label small fw-semibold">Kode Kategori</label>
              <input type="text" id="kdKategoriInput" name="kd_kategori" placeholder="Kode Kategori" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold">Keterangan</label>
              <input type="text" name="keterangan" placeholder="Keterangan" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            <button class="btn-forest" type="submit" name="addnewkategori">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="offcanvas offcanvas-start text-white" id="mobileSidebar" style="background:#1f3b2d;width:260px;">
    <div class="offcanvas-header border-bottom border-light border-opacity-25">
      <h5 class="offcanvas-title fw-bold">SIBARANG</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
      <a class="nav-item-link" href="beranda.php"><i class="fas fa-home"></i><span>Dashboard</span></a>
      <a class="nav-item-link active" href="kategori.php"><i class="fas fa-list"></i><span>Data Kategori</span></a>
      <a class="nav-item-link" href="index.php"><i class="fas fa-boxes"></i><span>Data Barang</span></a>
      <a class="nav-item-link" href="masuk.php"><i class="fas fa-arrow-down"></i><span>Barang Masuk</span></a>
      <a class="nav-item-link" href="keluar.php"><i class="fas fa-arrow-up"></i><span>Barang Keluar</span></a>
      <a class="nav-item-link" href="kelola_user.php"><i class="fas fa-users-cog"></i><span>Kelola User</span></a>
      <a class="nav-item-link logout-link" href="../../actions/logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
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
          zeroRecords: 'Belum ada data kategori',
          paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
      const kategoriInput = document.getElementById('kategoriInput');
      const kodeInput = document.getElementById('kdKategoriInput');
      if (!kategoriInput || !kodeInput) return;

      kategoriInput.addEventListener('input', function () {
        const kategori = kategoriInput.value.trim().toLowerCase();
        let suffix = '';
        if (kategori.includes('elektronik')) suffix = 'ELK';
        else if (kategori.includes('perabot') || kategori.includes('kantor')) suffix = 'FUR';
        else if (kategori.includes('it') || kategori.includes('komputasi')) suffix = 'ITK';
        else suffix = kategori.substring(0, 3).toUpperCase();
        kodeInput.value = suffix ? 'KTG-' + suffix : '';
      });
    });
  </script>
</body>
</html>