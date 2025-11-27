<?php
require_once "config.php"; // en $pdo tenemos el objeto para hacer consultas a la base de datos
if(isset($_POST["id"])){
    $id = $_POST["id"];

    $consulta = "DELETE FROM productos WHERE id=:identificador";

    $smt = $pdo->prepare($consulta);
    $smt->bindParam(':identificador', $id); // concatenamos el id a la consulta
    $smt->execute();
    header("Location: index.php");
    exit;
}