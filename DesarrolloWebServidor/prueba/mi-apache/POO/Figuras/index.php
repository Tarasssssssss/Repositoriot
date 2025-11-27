<?php
namespace POO\Figuras;

require_once "Figuras/Cuadrado.php";
require_once "Figuras/Circulo.php";
require_once "Figuras/Rectangulo.php";
require_once "Figuras/Triangulo.php";

use POO\Figuras\Cuadrado;
use POO\Figuras\Circulo;
use POO\Figuras\Rectangulo;
use POO\Figuras\Triangulo;

$figuras = [
    new Cuadrado(5),
    new Circulo(3),
    new Rectangulo(4, 8),
    new Triangulo(6, 4, 6, 5, 4)
];

foreach ($figuras as $figura) {
    echo "<h3>Figura: " . get_class($figura) . "</h3>";
    echo "Área: " . round($figura->area(), 2) . "<br>";
    echo "Perímetro: " . round($figura->perimetro(), 2) . "<br><br>";
}
?>