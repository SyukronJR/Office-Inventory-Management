<?php
include 'function.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM login WHERE id = '$id'");

header("Location: kelola_user.php");
exit;
