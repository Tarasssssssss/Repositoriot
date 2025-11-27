<?php
namespace POO\Animales;

require_once "Perro.php";
require_once "Pajaro.php";

$animales = [new Perro(), new Pajaro()];

foreach ($animales as $a) {
    $a->hacerSonido();
    $a->moverse();
    echo "<br>";
}
?>