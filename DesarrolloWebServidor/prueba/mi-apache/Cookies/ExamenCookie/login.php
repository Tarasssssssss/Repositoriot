<?php
session_start();
$usuarios = [
    "admin" => "1234",
    "usuario" => "abcd"
];

if (isset($_POST["usuario"]) && isset($_POST["password"])) {
    $usuario = $_POST["usuario"];
    $contrasenya = $_POST["password"];

    if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $contrasenya) {
        $_SESSION["usuario"] = $usuario;
        header("Location: lista_compra.php");
        exit;
    } else {
        header("Location: index.php?error=1");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}