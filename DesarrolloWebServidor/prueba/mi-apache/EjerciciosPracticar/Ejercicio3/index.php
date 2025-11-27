<?php
$array = [];

    for($i = 0; $i < 11; $i++) {
        $array[] = rand(1,30);
    }
    echo json_encode($array);

    $maximo = max($array);
    echo "El valor maximo es: " . $maximo;