<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password_original = $_POST['password'];
    $password_confirm = $_POST['confirmPassword'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Formato de email inválido.");
    }

    if ($password_original !== $password_confirm) {
        die("Error: Las contraseñas no coinciden.");
    }

    $contraseña_hasheada = password_hash($password_original, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, contrasenna) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $contraseña_hasheada);

    if ($stmt->execute()) {
        echo "Usuario registrado exitosamente.";
    } else {
        if ($conn->errno === 1062) {
            echo "Error: El correo electrónico ya está registrado.";
        } else {
            // Mensaje genérico o log para otros errores
            error_log("Error de registro: " . $conn->error);
            echo "Error al registrar usuario. Inténtelo de nuevo más tarde.";
        }
    }

    $stmt->close();
    $conn->close();
}