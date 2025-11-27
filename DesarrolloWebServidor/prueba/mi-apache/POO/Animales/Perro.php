<?php
namespace POO\Animales;
require_once "Animal.php";

class Perro implements Animal {
    public function hacerSonido() {
        echo "Guau!<br>";
    }

    public function moverse() {
        echo "El perro corre sobre cuatro patas.<br>";
    }
}
?>