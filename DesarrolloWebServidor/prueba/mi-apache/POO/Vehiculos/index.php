<?php
namespace POO\Vehiculos;

require_once "Coche.php";
require_once "Moto.php";

$coche = new Coche("Toyota", "Corolla");
$moto = new Moto("Yamaha", "MT-07");

$coche->acelerar();
$coche->acelerar();
$moto->acelerar();
$moto->frenar();

echo "<h2>🚗 Vehículos en movimiento</h2>";
echo $coche->info() . "<br>";
echo $moto->info() . "<br>";
?>