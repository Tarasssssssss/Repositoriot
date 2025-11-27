<?php
namespace POO\Animales;
require_once "Animal.php";

class Pajaro implements Animal {
    public function hacerSonido() {
        echo "Pío!<br>";
    }

    public function moverse() {
        echo "El pájaro vuela en el cielo.<br>";
    }
}
?>