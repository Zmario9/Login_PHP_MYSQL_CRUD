<?php
// Se trae la información de la sesión iniciada
session_start();
include 'conexion.php';

if (!isset($_SESSION['user_id'])) 
    die("Acceso denegado. Debes iniciar sesión.");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_SESSION['user_id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "UPDATE usuarios SET nombre=?, email=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $email, $id);

    if ($stmt->execute()) {
        $_SESSION['usuario'] = $nombre;
        header("Location: dashboard.php?update=success");
        exit;
    } else {
        echo "Error al actualizar usuario.";
    }

    $stmt->close();
    $conn->close();
}
