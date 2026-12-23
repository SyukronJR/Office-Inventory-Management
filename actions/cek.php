<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['log']) || !empty($_SESSION['login']);

if (!$isLoggedIn) {
    header('Location: /sibarang/login.php');
    exit;
}