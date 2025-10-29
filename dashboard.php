<?php
session_start();
include 'conexion.php';

// 1. Guardia de seguridad: Asegura que el usuario esté logueado
if (!isset($_SESSION['user_id'])) {
  header("Location: index.html");
  exit;
}

$id_usuario = $_SESSION['user_id'];

// 2. Consulta para obtener los datos actuales
$sql_select = "SELECT nombre, email FROM usuarios WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id_usuario);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$datos_usuario = $result_select->fetch_assoc();

if (!$datos_usuario) {
  die("Error: No se pudieron cargar los datos del usuario.");
}

$nombre_actual = htmlspecialchars($datos_usuario['nombre']);
$email_actual = htmlspecialchars($datos_usuario['email']);

$stmt_select->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <title>Modificar Perfil</title>
</head>

<body>
  <h2>Modificar Perfil</h2>
  <form action="actualizar.php" method="post">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $nombre_actual; ?>" required /><br />
    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $email_actual; ?>" required /><br />

    <button type="submit">Guardar Cambios</button>
  </form>
  <p><a href="dashboard.php">Cancelar y Volver</a></p>
</body>

</html>