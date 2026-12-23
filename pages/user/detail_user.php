<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: /sibarang/index.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan atau tidak valid!'); window.location='barang_user.php';</script>";
    exit;
}

$idb = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        stock.idbarang,
        stock.kd_barang,
        stock.namabarang,
        stock.jml,
        stock.status,
        stock.gambar,
        tbkategori.kategori
     FROM stock
     LEFT JOIN tbkategori ON stock.kategori = tbkategori.id_kategori
     WHERE stock.idbarang = ?
     LIMIT 1"
);

$data = null;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $idb);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res) {
        $data = mysqli_fetch_assoc($res);
    }
}

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='barang_user.php';</script>";
    exit;
}

$rootDir    = realpath(__DIR__ . '/../../');
$uploadsDir = $rootDir ? realpath($rootDir . '/uploads') : false;
$rawGambar  = trim((string) ($data['gambar'] ?? ''));

$gambarUrl = '/sibarang/uploads/default.jpg';
if ($rawGambar !== '' && $rootDir && $uploadsDir) {
    $cleanRel = ltrim(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $rawGambar), DIRECTORY_SEPARATOR);
    if (!str_starts_with($cleanRel, 'uploads' . DIRECTORY_SEPARATOR)) {
        $cleanRel = 'uploads' . DIRECTORY_SEPARATOR . basename($cleanRel);
    }
    $fullPath = realpath($rootDir . DIRECTORY_SEPARATOR . $cleanRel);
    if ($fullPath && is_file($fullPath) && str_starts_with($fullPath, $uploadsDir)) {
        $relWeb = str_replace(DIRECTORY_SEPARATOR, '/', substr($fullPath, strlen($rootDir) + 1));
        $gambarUrl = '/sibarang/' . $relWeb;
    }
}

$namaBarang = htmlspecialchars((string) ($data['namabarang'] ?? '-'), ENT_QUOTES, 'UTF-8');
$kategori   = htmlspecialchars((string) ($data['kategori'] ?? '-'), ENT_QUOTES, 'UTF-8');
$kdBarang   = htmlspecialchars((string) ($data['kd_barang'] ?? '-'), ENT_QUOTES, 'UTF-8');
$jml        = (int) ($data['jml'] ?? 0);
$status     = htmlspecialchars((string) ($data['status'] ?? 'Tersedia'), ENT_QUOTES, 'UTF-8');
$username   = htmlspecialchars((string) ($_SESSION['username'] ?? 'User'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sibarang | Detail Barang</title>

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
      --cream: #f8f0e1;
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
      display: flex;
      flex-direction: column;
    }

    .topbar {
      background: linear-gradient(175deg, var(--forest) 0%, var(--forest-dark) 100%);
      color: var(--cream);
      padding: 14px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .brand-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.05rem;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(248, 240, 225, 0.14);
      color: var(--cream);
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 0.84rem;
      font-weight: 600;
    }

    .detail-wrap {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 32px 18px;
    }

    .detail-card {
      width: 100%;
      max-width: 820px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 22px;
      box-shadow: 0 14px 34px rgba(19, 37, 28, 0.08);
      overflow: hidden;
    }

    .detail-header {
      padding: 22px 28px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .detail-header h1 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.35rem;
      color: var(--forest);
      margin: 0;
    }

    .img-box {
      background: #f5eee0;
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 260px;
    }

    .img-box img {
      max-width: 100%;
      max-height: 280px;
      object-fit: contain;
      border-radius: 12px;
    }

    .meta-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px dashed var(--border);
      gap: 16px;
    }

    .meta-row:last-child { border-bottom: none; }

    .meta-label {
      color: var(--ink-muted);
      font-size: 0.9rem;
      font-weight: 500;
    }

    .meta-value {
      color: var(--ink);
      font-weight: 600;
      text-align: right;
    }

    .status-badge {
      background: #e6f0ec;
      color: var(--forest);
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 0.82rem;
      font-weight: 700;
    }

    .btn-forest {
      background: var(--forest);
      color: var(--cream);
      border: none;
      border-radius: 10px;
      padding: 9px 18px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-forest:hover {
      background: var(--forest-dark);
      color: var(--cream);
    }
  </style>
</head>
<body>
  <header class="topbar">
    <h2 class="brand-title"><i class="fas fa-warehouse"></i><span>SIBARANG</span></h2>
    <div class="user-pill"><i class="fas fa-user-circle"></i><span><?= $username; ?></span></div>
  </header>

  <main class="detail-wrap">
    <div class="detail-card">
      <div class="detail-header">
        <h1>Detail Barang</h1>
        <a href="barang_user.php" class="btn-forest">
          <i class="fas fa-arrow-left"></i><span>Kembali</span>
        </a>
      </div>

      <div class="p-4 p-md-5">
        <div class="row g-4 align-items-center">
          <div class="col-md-5">
            <div class="img-box">
              <img src="<?= htmlspecialchars($gambarUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= $namaBarang; ?>">
            </div>
          </div>

          <div class="col-md-7">
            <h3 class="h4 fw-bold mb-3" style="color:var(--forest);"><?= $namaBarang; ?></h3>

            <div class="meta-row">
              <span class="meta-label">Kategori</span>
              <span class="meta-value"><?= $kategori; ?></span>
            </div>
            <div class="meta-row">
              <span class="meta-label">Kode Barang</span>
              <span class="meta-value"><code><?= $kdBarang; ?></code></span>
            </div>
            <div class="meta-row">
              <span class="meta-label">Jumlah Stok</span>
              <span class="meta-value"><?= $jml; ?></span>
            </div>
            <div class="meta-row">
              <span class="meta-label">Status</span>
              <span class="meta-value"><span class="status-badge"><?= $status; ?></span></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>