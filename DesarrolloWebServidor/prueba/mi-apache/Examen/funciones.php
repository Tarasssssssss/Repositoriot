<?php
    function inicializar_array($min, $max) {
        if ($min > $max) {
            return []; 
        }

        $resultado = [];

        for ($i = $min; $i <= $max; $i++) {
            $resultado[] = $i;
        }

        return $resultado;
    }

    print_r(inicializar_array(3, 6)); 
    echo "<br>";
    print_r(inicializar_array(6, 3)); 
?>