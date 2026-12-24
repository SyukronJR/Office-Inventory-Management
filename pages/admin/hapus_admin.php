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
$currentUserId = (int) ($_SESSION['iduser'] ?? $_SESSION['userid'] ?? 0);

if ($currentUserId > 0 && $currentUserId === $id) {
    echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri!'); window.location.href='kelola_user.php';</script>";
    exit;
}

$deleted = false;

if (function_exists('hapusUserById')) {
    $deleted = (bool) hapusUserById($id);
} else {
    $stmt = mysqli_prepare($conn, 'DELETE FROM `login` WHERE iduser = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $deleted = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
    }
}

if ($deleted) {
    echo "<script>alert('User berhasil dihapus!'); window.location.href='kelola_user.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus user.'); window.location.href='kelola_user.php';</script>";
}
exit;