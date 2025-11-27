<?php
namespace POO\RectanguloTriangulo;

require_once "Rectangulo.php";
require_once "Triangulo.php";

$rect = new Rectangulo(5, 3);
$tri = new Triangulo(4, 2);

echo "Rectángulo → Área: " . $rect->area() . ", Perímetro: " . $rect->perimetro() . "<br>";
echo "Triángulo → Área: " . $tri->area() . ", Perímetro: " . $tri->perimetro() . "<br>";
?>