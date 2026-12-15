<?php
require 'function.php';

if(isset($_GET['idbarang'])) {
    $idbarang = $_GET['idbarang'];
    $query = mysqli_query($conn, "SELECT jml FROM stock WHERE idbarang='$idbarang'");
    $result = mysqli_fetch_assoc($query);
    echo json_encode($result);
}
?>
