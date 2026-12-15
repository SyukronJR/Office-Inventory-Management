<?php
require 'function.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: kelola_user.php");
    exit;
}

$id = intval($_GET['id']);

// Cegah user menghapus diri sendiri (opsional)
if (isset($_SESSION['userid']) && $_SESSION['userid'] == $id) {
    echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri!'); window.location.href='kelola_user.php';</script>";
    exit;
}

if (hapusUserById($id)) {
    echo "<script>alert('User berhasil dihapus!'); window.location.href='kelola_user.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus user.'); window.location.href='kelola_user.php';</script>";
}
