<?php
$array = [];

    for($i = 0; $i < 11; $i++) {
        $array[] = rand(1,30);
    }
    echo print_r($array) . "<br>";

    $sum = array_sum($array);       // Suma de todos los elementos
    $count = count($array);         // Número de elementos
    $media = $sum / $count;         // Valor medio

    echo "Valor medio: " . $media;