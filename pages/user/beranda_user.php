<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: /sibarang/index.php');
    exit;
}

$totalBarang = getTotalBarang();
$totalMasuk  = getTotalMasuk();
$totalKeluar = getTotalKeluar();

$currentPage = basename($_SERVER['PHP_SELF']);
$username    = htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sibarang | Beranda</title>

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

    .app-shell {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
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

    .brand-sub {
      font-size: 0.74rem;
      color: var(--cream-muted);
    }

    .nav-menu {
      display: flex;
      flex-direction: column;
      gap: 6px;
      flex: 1;
    }

    .nav-item-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 14px;
      border-radius: 12px;
      color: var(--cream-muted);
      text-decoration: none;
      font-size: 0.92rem;
      font-weight: 500;
      transition: background 0.18s ease, color 0.18s ease;
    }

    .nav-item-link:hover {
      background: var(--forest-hover);
      color: var(--cream);
    }

    .nav-item-link.active {
      background: var(--cream);
      color: var(--forest);
      font-weight: 700;
    }

    .nav-item-link i {
      width: 18px;
      text-align: center;
    }

    .logout-link {
      margin-top: auto;
      color: #fecaca;
      border: 1px solid rgba(254, 202, 202, 0.25);
    }

    .logout-link:hover {
      background: rgba(239, 68, 68, 0.18);
      color: #fff;
    }

    /* Main Area */
    .main-area {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      background: rgba(255, 253, 249, 0.88);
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

    .content-wrap {
      padding: 28px;
      max-width: 1200px;
      width: 100%;
    }

    .hero-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 28px 32px;
      box-shadow: 0 12px 30px rgba(19, 37, 28, 0.06);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .hero-card h2 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.55rem;
      margin: 0 0 6px;
      color: var(--forest);
    }

    .hero-card p {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.95rem;
    }

    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 22px 24px;
      box-shadow: 0 8px 22px rgba(19, 37, 28, 0.05);
      height: 100%;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(19, 37, 28, 0.09);
    }

    .stat-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }

    .stat-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--ink-muted);
    }

    .stat-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      font-size: 1.1rem;
    }

    .stat-value {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 2.1rem;
      font-weight: 800;
      line-height: 1;
      color: var(--ink);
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
          <div class="brand-sub">Inventaris Kantor</div>
        </div>
      </div>

      <nav class="nav-menu">
        <a class="nav-item-link <?= $currentPage === 'beranda_user.php' ? 'active' : '' ?>" href="beranda_user.php">
          <i class="fas fa-home"></i><span>Beranda</span>
        </a>
        <a class="nav-item-link <?= $currentPage === 'barang_user.php' ? 'active' : '' ?>" href="barang_user.php">
          <i class="fas fa-boxes"></i><span>Data Barang</span>
        </a>
        <a class="nav-item-link <?= $currentPage === 'masuk_user.php' ? 'active' : '' ?>" href="masuk_user.php">
          <i class="fas fa-arrow-down"></i><span>Barang Masuk</span>
        </a>
        <a class="nav-item-link <?= $currentPage === 'keluar_user.php' ? 'active' : '' ?>" href="keluar_user.php">
          <i class="fas fa-arrow-up"></i><span>Barang Keluar</span>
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
          <h2 class="topbar-title">Beranda User</h2>
        </div>
        <div class="user-pill">
          <i class="fas fa-user-circle"></i>
          <span><?= $username ?></span>
        </div>
      </header>

      <main class="content-wrap">
        <section class="hero-card mb-4">
          <div>
            <h2>Selamat Datang di Sistem Inventaris Barang</h2>
            <p>Pantau stok gudang, barang masuk, dan barang keluar secara ringkas.</p>
          </div>
          <a href="barang_user.php" class="btn px-4 py-2 rounded-pill fw-semibold" style="background:#1f3b2d;color:#f8f0e1;">
            Lihat Data Barang
          </a>
        </section>

        <section class="row g-4">
          <div class="col-md-4">
            <div class="stat-card">
              <div class="stat-top">
                <span class="stat-label">Total Barang</span>
                <span class="stat-icon" style="background:#e6f0ec;color:#1f3b2d;"><i class="fas fa-box"></i></span>
              </div>
              <div class="stat-value"><?= (int) $totalBarang ?></div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card">
              <div class="stat-top">
                <span class="stat-label">Barang Masuk</span>
                <span class="stat-icon" style="background:#dcfce7;color:#15803d;"><i class="fas fa-arrow-down"></i></span>
              </div>
              <div class="stat-value"><?= (int) $totalMasuk ?></div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card">
              <div class="stat-top">
                <span class="stat-label">Barang Keluar</span>
                <span class="stat-icon" style="background:#fee2e2;color:#b91c1c;"><i class="fas fa-arrow-up"></i></span>
              </div>
              <div class="stat-value"><?= (int) $totalKeluar ?></div>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <div class="offcanvas offcanvas-start text-white" id="mobileSidebar" style="background:#1f3b2d;width:260px;">
    <div class="offcanvas-header border-bottom border-light border-opacity-25">
      <h5 class="offcanvas-title fw-bold">SIBARANG</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
      <a class="nav-item-link active" href="beranda_user.php"><i class="fas fa-home"></i><span>Beranda</span></a>
      <a class="nav-item-link" href="barang_user.php"><i class="fas fa-boxes"></i><span>Data Barang</span></a>
      <a class="nav-item-link" href="masuk_user.php"><i class="fas fa-arrow-down"></i><span>Barang Masuk</span></a>
      <a class="nav-item-link" href="keluar_user.php"><i class="fas fa-arrow-up"></i><span>Barang Keluar</span></a>
      <a class="nav-item-link logout-link" href="../../actions/logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>