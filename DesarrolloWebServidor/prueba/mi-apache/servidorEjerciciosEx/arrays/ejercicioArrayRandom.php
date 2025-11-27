<?php
$arrayRandom = [];
for ($i=0; $i < 10; $i++) {
    $random = rand(1,30);
    $arrayRandom [] = $random;
}

print_r($arrayRandom);
