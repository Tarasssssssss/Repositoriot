<?php
session_start();
if (isset($_SESSION["usuario"])) {
    header("Location: lista_compra.php");
    exit;
}

$error = isset($_GET["error"]) && $_GET["error"] == 1;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nombre</title>
    
</head>
<body>
    <form action="login.php" method="POST">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" required>
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit">Guardar</button>
        <?php if ($error): ?>
        <p style='color: red;'>Usuario o contraseña incorrecto</p>
        <?php endif; ?>
    </form>
</body>
</html>