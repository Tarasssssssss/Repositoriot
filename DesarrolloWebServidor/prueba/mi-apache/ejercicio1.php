<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Ejercicio 1 Suma de elementos
        $numeros = [2, 5, 8, 1, 4];
        $suma = array_sum($numeros);
        echo "Suma: ", $suma, "<br>";
    
    // Ejercicio 2 Encontrar el número más grande
        $masGrande = [2, 5, 8, 1, 4];
        $grande = max($masGrande);
        echo "El numero màs grande es ", $grande, "<br>";
    
    // Ejercicio 3 Contar elementos mayores que 10
        $mayor = [4, 12, 7, 25, 30, 3];
        $contador = 0;
         foreach($mayor as $numero){
            if($numero > 10){
                $contador++;
            }
         }

         if($contador > 0){
            echo "Numeros mayores de 10; ", $contador;
         }else{
            echo "No se ha encontrado ningun numero mayor de 10";
         }
         echo "<br>";
    // Ejercicio 4 Agregar un nuevo elemento al final
        $frutas = ['Manzana', 'Banana'];
        array_push($frutas, "Naranja");
        print_r($frutas);
        echo "<br>";
    // Ejercicio 5 Ordenar alfabéticamente
        $nombres = ["Luis", "Ana", "Carlos"];
        sort($nombres);
        print_r($nombres);
        echo "<br>";

    // Ejercicio 6 Eliminar un elemento específico
        $colores = ['rojo', 'verde', 'azul', 'amarillo'];
        unset($colores[1]);
        print_r($colores);
        echo "<pre>";
        var_dump($colores);
        echo "</pre>";
        echo "[" . implode(", ", $colores) . "]";
    
    // ARRAYS ASOCIATIVOS
    // Ejercicio 1 Recorrer e imprimir clave => valor
        $persona = [
            "nombre" => "Lucia",
            "edad" => "28",
            "ciudad" => "Madrid"
        ];

        foreach($persona as $clave => $valor){
            echo $clave . ": " . $valor . "<br>";
        }
    
    // Ejercicio 2 Actualizar un valor
        $producto = [
            "nombre" => "Laptop",
            "precio" => "1500",
            "stock" => "25"
        ];

        $producto["precio"] = "1400";
        print_r($producto);
        echo "<br>";
    
    // Ejercicio 3 Agregar un nuevo par clave =&gt; valor
        $alumno = [
            "nombre" => "Pedro",
            "nota" => "8"
        ];

        $alumno["curso"] = "PHP bàsico";
        print_r($alumno);
    
    // Ejercicio 4 Comprobar si una clave existe
        $datos = [
        "email" => "test@example.com",
        "password" => "juan23"
        ];

        if (array_key_exists("password", $datos)) {
        echo "La clave password existe <br>";
        } else {
        echo "La clave password No existe <br>";
        }
    ?>
</body>
</html>