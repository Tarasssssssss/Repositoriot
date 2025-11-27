<?php
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$host = getenv('DB_HOST');
$pass = getenv('DB_PASS');

$dns = "mysql:host=$host;dbname=$dbname";


$opciones = [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
];

try {
    $pdo = new PDO($dns, $username, $pass, $opciones);
    // echo "Conexión a la base de datos establecida correctamente.";
}catch (PDOException $e) {
    // Hubo un error al conectar a la base de datos
    die("Error de conexión a la base de datos: " . $e->getMessage());
}