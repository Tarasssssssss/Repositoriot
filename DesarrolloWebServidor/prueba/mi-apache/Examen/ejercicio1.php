<?php
    $array = [
        "Ana" => "7.5",
        "Luis" => "3.2",
        "Marta" => "9.1",
        "Jorge" => "5.0",
        "Sofia" => "8.8"
    ];
    foreach ($array as $nombre => $nota) {
        $suspendido = "Suspendido";
        $aprobado = "Aprobado";
        if($nota < 5){
            print "$nombre: $nota - $suspendido <br>";
        }else{
            print "$nombre: $nota - $aprobado <br>";
        }
    }


    $sum = array_sum($array);
    $count = count($array);
    $media = $sum / $count;
    print "Nota media del grupo:  $media ";
    


?>