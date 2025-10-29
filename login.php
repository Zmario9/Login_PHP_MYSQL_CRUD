<?php
session_start();
include 'conexion.php';
 /**
  * CREATE DATABASE tu_base_de_datos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; creacion de base de
  * datos con utf8
  */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, nombre, contrasenna FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['contrasenna'])) {
            $_SESSION['usuario'] = $row['nombre'];
            $_SESSION['user_id'] = $row['id'];
            header("Location: dashboard.php"); 
            exit;
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }
    
    $stmt->close();
    $conn->close();
}
?>