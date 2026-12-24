<?php
require_once __DIR__ . '/../../config/function.php';
require_once __DIR__ . '/../../actions/cek.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /sibarang/index.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: kelola_user.php');
    exit;
}

$id = (int) $_GET['id'];

$stmtSelect = mysqli_prepare($conn, 'SELECT iduser, username, role FROM `login` WHERE iduser = ? LIMIT 1');
$user = null;
if ($stmtSelect) {
    mysqli_stmt_bind_param($stmtSelect, 'i', $id);
    mysqli_stmt_execute($stmtSelect);
    $resSelect = mysqli_stmt_get_result($stmtSelect);
    if ($resSelect) {
        $user = mysqli_fetch_assoc($resSelect);
    }
    mysqli_stmt_close($stmtSelect);
}

if (!$user) {
    echo "<script>alert('User tidak ditemukan!'); window.location.href='kelola_user.php';</script>";
    exit;
}

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = trim((string) ($_POST['username'] ?? ''));
    $newRole     = (string) ($_POST['role'] ?? 'user');
    $newPassword = (string) ($_POST['password'] ?? '');

    if ($newUsername === '') {
        $errorMsg = 'Username wajib diisi.';
    } elseif (!in_array($newRole, ['admin', 'user'], true)) {
        $errorMsg = 'Role tidak valid.';
    } else {
        if ($newPassword !== '') {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmtUpdate = mysqli_prepare(
                $conn,
                'UPDATE `login` SET username = ?, password = ?, role = ? WHERE iduser = ?'
            );
            if ($stmtUpdate) {
                mysqli_stmt_bind_param($stmtUpdate, 'sssi', $newUsername, $passwordHash, $newRole, $id);
            }
        } else {
            $stmtUpdate = mysqli_prepare(
                $conn,
                'UPDATE `login` SET username = ?, role = ? WHERE iduser = ?'
            );
            if ($stmtUpdate) {
                mysqli_stmt_bind_param($stmtUpdate, 'ssi', $newUsername, $newRole, $id);
            }
        }

        if (!empty($stmtUpdate) && mysqli_stmt_execute($stmtUpdate)) {
            mysqli_stmt_close($stmtUpdate);
            if ($id === (int) ($_SESSION['iduser'] ?? 0)) {
                $_SESSION['username'] = $newUsername;
                $_SESSION['role'] = $newRole;
            }
            echo "<script>alert('Data berhasil diubah'); window.location.href='kelola_user.php';</script>";
            exit;
        }

        if (!empty($stmtUpdate)) {
            mysqli_stmt_close($stmtUpdate);
        }
        $errorMsg = 'Gagal mengubah data user.';
    }

    $user['username'] = $newUsername;
    $user['role'] = $newRole;
}

$currentPage = 'kelola_user.php';
$adminName   = htmlspecialchars((string) ($_SESSION['username'] ?? 'Admin'), ENT_QUOTES, 'UTF-8');
$editUser    = htmlspecialchars((string) ($user['username'] ?? ''), ENT_QUOTES, 'UTF-8');
$editRole    = (string) ($user['role'] ?? 'user');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Sibarang | Edit User (Admin)</title>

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

    .content-wrap { padding: 28px; max-width: 840px; width: 100%; }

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
      padding: 9px 18px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-forest:hover { background: var(--forest-dark); color: var(--cream); }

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
        <a class="nav-item-link" href="beranda.php">
          <i class="fas fa-home"></i><span>Dashboard</span>
        </a>

        <div class="nav-section">Kelola Data Barang</div>
        <a class="nav-item-link" href="kategori.php">
          <i class="fas fa-list"></i><span>Data Kategori</span>
        </a>
        <a class="nav-item-link" href="index.php">
          <i class="fas fa-boxes"></i><span>Data Barang</span>
        </a>
        <a class="nav-item-link" href="masuk.php">
          <i class="fas fa-arrow-down"></i><span>Barang Masuk</span>
        </a>
        <a class="nav-item-link" href="keluar.php">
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
          <h2 class="topbar-title">Edit User</h2>
        </div>
        <div class="user-pill">
          <i class="fas fa-user-shield"></i>
          <span><?= $adminName; ?></span>
        </div>
      </header>

      <main class="content-wrap">
        <div class="surface-card">
          <div class="surface-header">
            <h3 class="h5 fw-bold mb-0" style="color:var(--forest);">Ubah Akun #<?= $id; ?></h3>
          </div>

          <div class="p-4">
            <?php if ($errorMsg !== ''): ?>
              <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="edit_admin.php?id=<?= $id; ?>" autocomplete="off">
              <div class="mb-3">
                <label for="username" class="form-label small fw-semibold">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="<?= $editUser; ?>" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password Baru <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" id="password" class="form-control">
              </div>

              <div class="mb-4">
                <label for="role" class="form-label small fw-semibold">Role</label>
                <select name="role" id="role" class="form-select" required>
                  <option value="admin" <?= $editRole === 'admin' ? 'selected' : ''; ?>>admin</option>
                  <option value="user" <?= $editRole === 'user' ? 'selected' : ''; ?>>user</option>
                </select>
              </div>

              <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn-forest">
                  <i class="fas fa-save"></i><span>Simpan Perubahan</span>
                </button>
                <a href="kelola_user.php" class="btn btn-outline-secondary">Kembali</a>
              </div>
            </form>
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
      <a class="nav-item-link" href="keluar.php"><i class="fas fa-arrow-up"></i><span>Barang Keluar</span></a>
      <a class="nav-item-link active" href="kelola_user.php"><i class="fas fa-users-cog"></i><span>Kelola User</span></a>
      <a class="nav-item-link logout-link" href="../../actions/logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>