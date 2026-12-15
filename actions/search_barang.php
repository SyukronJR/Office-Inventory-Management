<?php
// Create a new mysqli connection
$conn = new mysqli("localhost", "root", "", "sibarang");

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the query parameter from the GET request
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Prepare the SQL statement with a placeholder
$sql = $conn->prepare("SELECT * FROM stock WHERE namabarang LIKE ?");
$searchQuery = '%' . $query . '%';
$sql->bind_param("s", $searchQuery);

// Execute the query
$sql->execute();
$result = $sql->get_result();

// Fetch the results and display them
while ($row = $result->fetch_assoc()) {
    $kd_stock = $row['namabarang'];
    $id_stock = $row['idbarang'];
    echo '<div class="search-result" onclick="selectBarang(\'' . addslashes($row["idbarang"]) . '\', \'' . addslashes($row["namabarang"]) . '\')">' . htmlspecialchars($row["namabarang"], ENT_QUOTES, 'UTF-8') . '</div>';
}

// Close the statement and connection
$sql->close();
$conn->close();
?>
