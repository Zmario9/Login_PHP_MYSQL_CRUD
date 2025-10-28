<?php
include 'conexion.php';

$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<p>ID: " . $row["id"] . " - Nombre: " . $row["nombre"] . " - Email: " . $row["email"] . "</p>";
}

$conn->close();
?>
