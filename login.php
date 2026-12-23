<?php
require_once __DIR__ . '/config/function.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT iduser, username, password, role FROM `login` WHERE `username` = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['login'] = true;
            $_SESSION['iduser'] = $user['iduser'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: index.php');
            } else {
                header('Location: pages/user/beranda_user.php');
            }
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — Office Inventory Management</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg-outer-start: #f8f0e1;
      --bg-outer-end: #e9dec8;
      --panel-left: #fffdf9;
      --panel-right-start: #1f3b2d;
      --panel-right-end: #13251c;
      --accent: #1f3b2d;
      --accent-hover: #162b20;
      --cream-text: #f8f0e1;
      --cream-muted: rgba(248, 240, 225, 0.82);
      --ink-primary: #15221b;
      --ink-secondary: #5c6b62;
      --input-bg: #f3ece0;
      --input-border: #dfd3be;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      font-family: 'Inter', sans-serif;
      color: var(--ink-primary);
      background: linear-gradient(135deg, var(--bg-outer-start) 0%, var(--bg-outer-end) 100%);
    }

    .auth-card {
      width: 100%;
      max-width: 900px;
      min-height: 520px;
      background: var(--panel-left);
      border-radius: 24px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 1.05fr 0.95fr;
      box-shadow: 0 24px 60px rgba(19, 37, 28, 0.14);
      border: 1px solid rgba(31, 59, 45, 0.08);
    }

    .form-side {
      padding: 48px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 2.1rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--ink-primary);
      margin-bottom: 8px;
    }

    .form-subtitle {
      font-size: 0.92rem;
      color: var(--ink-secondary);
      margin-bottom: 24px;
    }

    .alert-error {
      background: #fdecec;
      color: #8f1d1d;
      border: 1px solid #f3c2c2;
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 0.86rem;
      margin-bottom: 16px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-label {
      display: block;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--ink-primary);
      margin-bottom: 6px;
    }

    .form-input {
      width: 100%;
      padding: 13px 16px;
      border-radius: 10px;
      border: 1px solid var(--input-border);
      background: var(--input-bg);
      font-family: 'Inter', sans-serif;
      font-size: 0.94rem;
      color: var(--ink-primary);
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .form-input:focus {
      background: #ffffff;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(31, 59, 45, 0.14);
    }

    .actions-row {
      margin-top: 22px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      gap: 12px;
    }

    .btn-primary-auth {
      background: var(--accent);
      color: var(--cream-text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.84rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      border: none;
      border-radius: 99px;
      padding: 12px 32px;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.15s ease;
    }

    .btn-primary-auth:hover {
      background: var(--accent-hover);
      transform: translateY(-1px);
    }

    .forgot-link {
      font-size: 0.86rem;
      font-weight: 500;
      color: var(--accent);
      text-decoration: none;
      border-bottom: 1px solid transparent;
      transition: border-color 0.2s ease, color 0.2s ease;
    }

    .forgot-link:hover {
      color: var(--accent-hover);
      border-bottom-color: var(--accent-hover);
    }

    .promo-side {
      background: linear-gradient(155deg, var(--panel-right-start) 0%, var(--panel-right-end) 100%);
      color: var(--cream-text);
      padding: 48px 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      border-top-left-radius: 190px;
      border-bottom-left-radius: 190px;
    }

    .promo-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 2.1rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 12px;
      color: var(--cream-text);
    }

    .promo-text {
      font-size: 0.94rem;
      line-height: 1.55;
      color: var(--cream-muted);
      max-width: 260px;
      margin-bottom: 24px;
    }

    .btn-outline-cream {
      display: inline-block;
      color: var(--cream-text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.8rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      border: 1.5px solid rgba(248, 240, 225, 0.55);
      border-radius: 999px;
      padding: 11px 30px;
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .btn-outline-cream:hover {
      background: var(--cream-text);
      color: var(--accent);
      border-color: var(--cream-text);
    }

    @media (max-width: 768px) {
      .auth-card {
        grid-template-columns: 1fr;
        border-radius: 20px;
      }

      .form-side {
        padding: 36px 26px;
      }

      .promo-side {
        padding: 36px 26px;
        border-radius: 120px 120px 0 0;
      }
    }
  </style>
</head>
<body>
  <main class="auth-card">
    <section class="form-side">
      <h1 class="form-title">Sign In</h1>
      <p class="form-subtitle">Enter your username and password to continue</p>

      <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form action="" method="POST">
        <div class="form-group">
          <label class="form-label" for="username">Username</label>
          <input class="form-input" id="username" name="username" type="text" placeholder="Enter your username" required />
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input class="form-input" id="password" name="password" type="password" placeholder="Enter your password" required />
        </div>

        <div class="actions-row">
          <a class="forgot-link" href="forgot-password.php">Forgot password?</a>
          <button class="btn-primary-auth" type="submit" name="login">Sign In</button>
        </div>
      </form>
    </section>

    <aside class="promo-side">
      <h2 class="promo-title">Hello!</h2>
      <p class="promo-text">Don't have an account yet? Register here to request access.</p>
      <a class="btn-outline-cream" href="register.php">Sign Up</a>
    </aside>
  </main>
</body>
</html>