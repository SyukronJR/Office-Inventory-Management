<?php
if (isset($_GET['idbarang'])) {
    $idbarang = intval($_GET['idbarang']);
    $conn = new mysqli("localhost", "root", "", "sibarang");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT kd_barang, idbarang, namabarang FROM stock WHERE idbarang = $idbarang";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode(array("kd_barang" => "", "idbarang" => "", "namabarang" => ""));
    }

    $conn->close();
}
?>
