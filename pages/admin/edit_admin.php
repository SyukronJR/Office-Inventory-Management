<?php
require 'function.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: kelola_user.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM login WHERE iduser = $id"));
if (!$user) {
    echo "<script>alert('User tidak ditemukan!'); window.location.href='kelola_user.php';</script>";
    exit;
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE login SET username = '$username', password = '$passwordHash', role = '$role' WHERE iduser = $id";
    } else {
        $query = "UPDATE login SET username = '$username', role = '$role' WHERE iduser = $id";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diubah'); window.location.href='kelola_user.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit User</h2>
    <form method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Username:</label>
            <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password Baru (kosongkan jika tidak diubah):</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role:</label>
            <select name="role" id="role" class="form-control" required>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>admin</option>
                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>user</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="kelola_user.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
