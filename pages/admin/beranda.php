<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /sibarang/index.php');
    exit;
}

if (function_exists('getTotalBarang')) {
    $totalBarang = (int) getTotalBarang();
} else {
    $q = mysqli_query($conn, 'SELECT COALESCE(SUM(jml), 0) AS total FROM stock');
    $totalBarang = $q ? (int) (mysqli_fetch_assoc($q)['total'] ?? 0) : 0;
}

if (function_exists('getTotalMasuk')) {
    $totalMasuk = (int) getTotalMasuk();
} else {
    $q = mysqli_query($conn, 'SELECT COALESCE(SUM(qty), 0) AS total FROM masuk');
    $totalMasuk = $q ? (int) (mysqli_fetch_assoc($q)['total'] ?? 0) : 0;
}

if (function_exists('getTotalKeluar')) {
    $totalKeluar = (int) getTotalKeluar();
} else {
    $q = mysqli_query($conn, 'SELECT COALESCE(SUM(qty), 0) AS total FROM keluar');
    $totalKeluar = $q ? (int) (mysqli_fetch_assoc($q)['total'] ?? 0) : 0;
}

$currentPage = basename($_SERVER['PHP_SELF']);
$username    = htmlspecialchars((string) ($_SESSION['username'] ?? 'Admin'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Sistem Informasi Stok Barang" />
  <meta name="author" content="RCBM" />
  <title>Sibarang | Dashboard Admin</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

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

    .welcome-box {
      background: linear-gradient(145deg, var(--forest) 0%, var(--forest-dark) 100%);
      color: var(--cream);
      border-radius: 22px;
      padding: 32px;
      box-shadow: 0 14px 34px rgba(19, 37, 28, 0.12);
      margin-bottom: 24px;
    }

    .welcome-box .lead { color: var(--cream-muted); margin-bottom: 0; }

    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 10px 26px rgba(19, 37, 28, 0.06);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      height: 100%;
    }

    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 32px rgba(19, 37, 28, 0.11);
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: #efe6d4;
      color: var(--forest);
      display: grid;
      place-items: center;
      font-size: 1.25rem;
      margin-bottom: 16px;
    }

    .stat-label { color: var(--ink-muted); font-size: 0.9rem; font-weight: 600; margin: 0 0 6px; }
    .stat-value {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 2rem;
      color: var(--forest);
      margin: 0;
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
          <h2 class="topbar-title">Dashboard Admin</h2>
        </div>
        <div class="user-pill">
          <i class="fas fa-user-shield"></i>
          <span><?= $username; ?></span>
        </div>
      </header>

      <main class="content-wrap">
        <section class="welcome-box">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <span class="badge rounded-pill px-3 py-2" style="background:rgba(248,240,225,0.16);color:var(--cream);">
              Sistem Informasi Inventaris Barang Kantor
            </span>
            <span id="clock" class="small" style="color:var(--cream-muted);"></span>
          </div>
          <h3 class="h2 fw-bold mb-2">Selamat Datang, <?= $username; ?></h3>
          <p class="lead">Kelola stok barang, kategori, transaksi masuk/keluar, dan akun pengguna secara terpusat.</p>
        </section>

        <div class="row g-4">
          <div class="col-md-4">
            <a href="index.php" class="text-decoration-none">
              <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                <p class="stat-label">Total Barang</p>
                <h4 class="stat-value"><?= number_format($totalBarang); ?></h4>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="masuk.php" class="text-decoration-none">
              <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-arrow-down"></i></div>
                <p class="stat-label">Barang Masuk</p>
                <h4 class="stat-value"><?= number_format($totalMasuk); ?></h4>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="keluar.php" class="text-decoration-none">
              <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-arrow-up"></i></div>
                <p class="stat-label">Barang Keluar</p>
                <h4 class="stat-value"><?= number_format($totalKeluar); ?></h4>
              </div>
            </a>
          </div>
        </div>
      </main>
    </div>
  </div>

  <div class="offcanvas offcanvas-start text-white" id="mobileSidebar" style="background:#1f3b2d;width:260px;">
    <div class="offcanvas-header border-bottom border-light border-opacity-25">
      <h5 class="offcanvas-title fw-bold">SIBARANG</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
      <a class="nav-item-link active" href="beranda.php"><i class="fas fa-home"></i><span>Dashboard</span></a>
      <a class="nav-item-link" href="kategori.php"><i class="fas fa-list"></i><span>Data Kategori</span></a>
      <a class="nav-item-link" href="index.php"><i class="fas fa-boxes"></i><span>Data Barang</span></a>
      <a class="nav-item-link" href="masuk.php"><i class="fas fa-arrow-down"></i><span>Barang Masuk</span></a>
      <a class="nav-item-link" href="keluar.php"><i class="fas fa-arrow-up"></i><span>Barang Keluar</span></a>
      <a class="nav-item-link" href="kelola_user.php"><i class="fas fa-users-cog"></i><span>Kelola User</span></a>
      <a class="nav-item-link logout-link" href="../../actions/logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function updateClock() {
      const now = new Date();
      document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID');
    }
    updateClock();
    setInterval(updateClock, 1000);
  </script>
</body>
</html>