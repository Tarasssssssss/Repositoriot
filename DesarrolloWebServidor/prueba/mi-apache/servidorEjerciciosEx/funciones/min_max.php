<?php
function max_min($max, $min) {
    $array = [];
    for ($i=$min; $i <= $max; $i++) { 
        $array [] = $i;
    }
    return $array;
}

$min = 5;
$max = 32;
$array = max_min($max, $min);
print_r($array);