<?php
require_once "index.php";
require_once "config.php"; 
if(isset($_POST["id"])){
    $id = $_POST["id"];

    $consulta = "SELECT * FROM productos ORDER BY id;

    $smt = $pdo->prepare($consulta);
    $smt->bindParam(':identificador', $id); 
    $smt->execute();
    header('Location index.php');
    exit;
}