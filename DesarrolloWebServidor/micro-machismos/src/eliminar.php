<?php 
require_once "config.php";  // en $pdo tendremos el objeto para hacer las consulas a la bd

if (isset($_POST["id"])){
    $id = $_POST["id"];


    $consulta = "DELETE FROM productos WHERE id=:identificador";


    $smt= $pdo->prepare ($consulta);
    $smt->bindParam(':identificador', $id);  //conectamos el :identificador con el valor
    $smt->execute();

    header("Location:index.php");
    exit;
}