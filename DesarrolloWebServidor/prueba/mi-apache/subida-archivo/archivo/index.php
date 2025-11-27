<?php
    $handle = fopen("tabla.txt", "w");
    // Si hubo un error se ejecuta el mensaje
    if(!$handle) die("Ha habido un error al abrir el fichero");
    $numero = 6;
    for($i = 0; $i < 11; $i++){
        $linea = "$numero x $i = " . ($numero * $i) . "\n";
        fwrite($handle, $linea);
    }
    echo "El fichero de ha creado correctamente";
    /* Cerramos el archivo */
    fclose($handle);

    /* Leer el fichero creado y mostrar el contenido en una tabla html */
    $handle = fopen("tabla.txt", "r");
    if(!$handle) die("Hubo un error al abrir el fichero para leerlo");
    echo "<table class='dm' cellspacing='0'; border='1'; style = 'border-color: red;'>";
    echo "<caption>Tabla del $numero</caption>";
    echo "<tr>";
    echo "<th>Operación</th>";
    echo "<th>Resultado</th>";
    echo "</tr>";
    while(($linea = fgets($handle))){
        $array_partes = explode("=", $linea);
        $operacion = $array_partes[0] . "=";
        $resultado = $array_partes[1];
        echo "<tr>";
        echo "<td>$operacion</td>";
        echo "<td>$resultado</td>";
        echo "</tr>";
    }
    echo "</table>";
    fclose($handle);
