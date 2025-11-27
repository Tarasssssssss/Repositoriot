<?php
namespace POO;

require_once "Cuadrado.php";
require_once "Circulo.php";

use POO\Figuras\Cuadrado;
use POO\Figuras\Circulo;

class Main {
    public static function run() {
        $cuadrado = new Cuadrado(4);
        echo "<h3>Figura: Cuadrado</h3>";
        echo "Área del cuadrado: " . $cuadrado->area() . "<br>";
        echo "Perímetro del cuadrado: " . $cuadrado->perimetro() . "<br><br>";

        $circulo = new Circulo(3);
        echo "<h3>Figura: Círculo</h3>";
        echo "Área del círculo: " . round($circulo->area(), 2) . "<br>";
        echo "Perímetro del círculo: " . round($circulo->perimetro(), 2) . "<br>";
    }
}

// Ejecutar el programa
Main::run();
?>

