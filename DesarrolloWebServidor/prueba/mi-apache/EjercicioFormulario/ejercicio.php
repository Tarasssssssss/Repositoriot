<?php
$error = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recuperamos los datos del POST
    $nombreApellido = $_POST["nombre"] ?? "";
    $email = $_POST["email"] ?? "";
    $url = $_POST["url"] ?? "";
    $sexo = $_POST["sexo"] ?? "";
    $numconv = $_POST["conv"] ?? "";
    $aficiones = $_POST["aficiones"] ?? [];
    $menu = $_POST["menu"] ?? [];

    // Validaciones
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error["email"] = "El email no es válido";
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $error["url"] = "La URL no es válida";
    }
    if (empty($sexo)) {
        $error["sexo"] = "No has elegido ninguna opción";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen</title>
    <style>
        .rojo { color: red; }
        table {
            border-collapse: collapse;
            border: 2px solid black;
        }
        th, td {
            border: 2px solid black;
            padding: 10px;
        }
    </style>
</head>
<body>
    <h1>Resumen</h1>
    <table>
        <tr>
            <th>Campo</th>
            <th>Valor</th>
        </tr>
        <tr>
            <td>Nombre y Apellidos</td>
            <td><?= htmlspecialchars($nombreApellido) ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td>
                <?php if (isset($error["email"])): ?>
                    <p class="rojo"><?= htmlspecialchars($error["email"]) ?></p>
                <?php else: ?>
                    <?= htmlspecialchars($email) ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>URL Página principal</td>
            <td>
                <?php if (isset($error["url"])): ?>
                    <p class="rojo"><?= htmlspecialchars($error["url"]) ?></p>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($url) ?>" target="_blank"><?= htmlspecialchars($url) ?></a>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>Sexo</td>
            <td>
                <?php if (isset($error["sexo"])): ?>
                    <p class="rojo"><?= htmlspecialchars($error["sexo"]) ?></p>
                <?php else: ?>
                    <?= htmlspecialchars($sexo) ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>Número de convivientes</td>
            <td><?= htmlspecialchars($numconv) ?></td>
        </tr>
        <tr>
            <td>Aficiones</td>
            <td><?= !empty($aficiones) ? htmlspecialchars(implode(", ", $aficiones)) : "Ninguna" ?></td>
        </tr>
        <tr>
            <td>Menú</td>
            <td><?= !empty($menu) ? htmlspecialchars(implode(", ", $menu)) : "Ninguno" ?></td>
        </tr>
    </table>
</body>
</html>