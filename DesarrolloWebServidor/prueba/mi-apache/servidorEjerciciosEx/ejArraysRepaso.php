<?php
//1. Suma de elementos
// Sumar todos los números del array
$numeros = [2, 5, 8, 1, 4];
$sumatorio = array_sum($numeros);
echo "La suma de los numero del arrya son $sumatorio";
print "<br><br>";

// 2. Encontrar el número más grande
// Mostrar el número mayor
$numeros = [15, 22, 8, 19, 30];
$numMaxarray = max($numeros);
echo "El numero mas grande del array es $numMaxarray";
print "<br><br>";

// 3. Contar elementos mayores que 10
// Contar cuántos son mayores que 10
$valores = [4, 12, 7, 25, 30, 3];
$lenght = count($valores);
echo "El numero de numeros que tiene el arry es $lenght";
print "<br><br>";

// 4. Agregar un nuevo elemento al final
// Agregar 'Naranja' al final del array
$frutas = ["Manzana", "Banana"];
array_push($frutas, "Naranja");
print_r($frutas);
print "<br><br>";

// 5. Ordenar alfabéticamente
// Ordenar el array de A a Z
$nombres = ['Luis', 'Ana', 'Carlos'];
sort($nombres);
print_r($nombres);
print "<br><br>";

// 6. Eliminar un elemento específico
// Eliminar 'verde' del array
$colores = ['rojo', 'verde', 'azul', 'amarillo'];
$indice = array_search("verde", $colores);
unset($colores[$indice]);
print_r($colores);
print "<br><br>";

//ARRAYS ASOCIATIVOS-
// 1. Recorrer e imprimir clave => valor
// Imprimir: nombre: Lucía, edad: 28, etc.
$persona = [
    'nombre' => 'Lucía',
    'edad' => 28,
    'ciudad' => 'Madrid'
];

foreach ($persona as $key => $value) {
    echo "$key: $value, ";
}
print "<br><br>";

//2. Actualizar un valor
// Cambiar el precio a 1400
$producto = [
    'nombre' => 'Laptop',
    'precio' => 1500,
    'stock' => 25
];
$producto["precio"] = 1400;
print_r($producto);
print "<br><br>";

// 3. Agregar un nuevo par clave => valor
// Agregar 'curso' => 'PHP Básico'
$alumno = [
    'nombre' => 'Pedro',
    'nota' => 8
];
$alumno["curso"] = "PHP Básico"; //Para añadir un nuevo campo/valor en un array asociativo.
print_r($alumno);
print "<br><br>";

// 4. Comprobar si una clave existe
// Verificar si existe la clave 'password'
$datos = [
    'email' => 'test@example.com',
    'usuario' => 'juan23',
    //'password' => '123'
];

foreach ($datos as $key => $value) {
    if ($key == "password") echo "Existe la clave password";
    else {
        echo "No existe la clave password";
        break;
    }
}
print "<br><br>";

// 5. Filtrar por valor
// Obtener solo los usuarios con rol 'admin'
$usuarios = [
    'ana' => 'admin',
    'juan' => 'editor',
    'sofia' => 'admin',
    'mario' => 'user'
];

$concat = "";
foreach ($usuarios as $key => $value) {
    if ($value == "admin") $concat .= "$key "; //concatenamos con ' . '
}

echo $concat;
print "<br><br>";

//6. Convertir array asociativo a JSON
// Convertir a JSON
$libro = [
    'titulo' => 'PHP para todos',
    'autor' => 'J. Perez',
    'anio' => 2023
];

$jsonCode = json_encode($libro);

echo $jsonCode;
print "<br><br>";

/*  Ejercicio 1: Creación y Acceso
Crea un array llamado frutas que contenga los siguientes elementos: "Manzana", "Pera", "Naranja", y "Uva".

Muestra por pantalla solo el elemento "Naranja".

Añade el elemento "Kiwi" al final del array.

Muestra el array completo para verificar el cambio. */

$frutas = ["Manzana", "Pera", "Naranja", "Uva"];

$index = array_search("Naranja", $frutas);
echo "$frutas[$index]";
print "<br>";
array_push($frutas, "Kiwi");
print_r($frutas);
print "<br><br>";

/* Ejercicio 2: Modificación y Conteo
Usando el array frutas del ejercicio anterior, cambia el valor "Pera" por "Fresa".

Muestra por pantalla cuántos elementos tiene el array después de la modificación.

Elimina el primer elemento del array (sin saber cuál es). */
for ($i = 0; $i < count($frutas); $i++) {
    if ($frutas[$i] == "Pera") $frutas[$i] = "Fresa";
}
echo "El numero de elementos que tiene el array " . count($frutas);
unset($frutas[0]);
print "<br>";
print_r($frutas);
print "<br><br>";

/* Ejercicio 3: Recorrido (Loop)
Crea un array llamado numeros con los valores del 10 al 50, en incrementos de 10 (es decir: 10, 20, 30, 40, 50).

Recorre el array usando un bucle foreach.

Dentro del bucle, imprime cada número, seguido de un salto de línea (<br>). */
$numeros = [10, 20, 30, 40, 50];

foreach ($numeros as $key) {
    print "$key <br>";
}
print "<br>";
/* Ejercicio 4: Creación y Cambio de Valor
Crea un array asociativo llamado usuario con las siguientes claves y valores:
'nombre' =>"Ana"
'edad' => 28
'ciudad' => "Madrid" 
Muestra por pantalla solo la edad de Ana.

Cambia el valor de la clave 'ciudad' a "Barcelona".

Muestra por pantalla la nueva ciudad.*/
$usuario = [
    'nombre' => 'ana',
    'edad' => 28,
    'ciudad' => 'Madrid'
];

echo $usuario["edad"];
$usuario["ciudad"] = "Barcelona";
print "<br>";
echo $usuario["ciudad"];
print "<br><br>";

/* Ejercicio 5: Nuevas Claves y Eliminación
Usando el array usuario del ejercicio anterior, añade una nueva clave: 'email' con el valor "ana@ejemplo.com".

Elimina completamente la clave 'edad' del array.

Muestra todo el array (usuario) para confirmar los cambios. */

$usuario["email"] = "ana@ejemplo.com";

unset($usuario["edad"]);

print_r($usuario);
print "<br><br>";

/* Ejercicio 6: Recorrido y Formato
Crea un array asociativo llamado productos con al menos 3 productos.
Recorre el array productos usando un bucle foreach para acceder tanto a la clave como al valor.
Dentro del bucle, imprime una frase con el siguiente formato para cada producto:
"El precio de [Nombre del Producto] es [Precio] €." */

$productos = [
    "Leche" => 1.92,
    "Cacao" => 3.45,
    "Fresas" => 6.56
];

foreach ($productos as $key => $value) {
    print "El precio de $key es de $value € <br>";
}
print "<br><br>";
/* Ejercicio 10: Extracción y Conteo Manual
Crea un array asociativo llamado votos que represente una pequeña encuesta. Las claves deben ser opciones de voto (ej. "Opción A", "Opción B", "Nulo") y los valores deben ser la cantidad de votos recibidos (ej. 15, 22, 3). Añade al menos 4 opciones.

-Inicializa una variable $total_votos a 0.

-Recorre el array votos con un bucle foreach.

-Dentro del bucle, suma la cantidad de votos de cada opción a la variable $total_votos.

-Después del bucle, muestra el total de votos.

-Muestra también un mensaje indicando la opción ganadora (la que tenga el mayor número de votos). */
$votos = [
    "Opción A" => 15,
    "Opción B" => 22,
    "Opcion C" => 3,
    "Nulo" => 0
];

$total_votos = 0;
$nunMax = 0;
$opcionGanador = "";
foreach ($votos as $key => $value) {
    print "$key: $value <br>";
    $total_votos += $value;
    if ($value > $nunMax) {
        $opcionGanador = $key;
        $numMax = $value;
    }
}
print "La cantidad de votos son $total_votos <br>";
$numMax = max($votos);
print "La opcion ganadora es $opcionGanador con $numMax <br>";

print "<br><br>";
/* Ejercicio 11: Normalización de Datos y Condicional Anidado
Crea un array anidado llamado clientes. Cada elemento debe ser un array asociativo con las claves 'nombre' y 'saldo'. Asegúrate de que algunos saldos sean negativos (deudas) y otros positivos.

Crea un nuevo array vacío llamado $cuentas_a_revisar.

Recorre el array clientes con un foreach.

Dentro del bucle, aplica la siguiente lógica condicional:

Si el 'saldo' es negativo, añade un nuevo elemento al array $cuentas_a_revisar. El nuevo elemento debe ser el nombre del cliente.

Si el 'saldo' es positivo y mayor a 1000, añade también el nombre del cliente a $cuentas_a_revisar, indicando que es una cuenta de alto valor.

Muestra el array $cuentas_a_revisar al finalizar. */
$clientes = ["Raul" => 100000, "Paola" => 22000, "Ismael" => -4200, "Jesus" => 500];

$cuentas_a_revisar = [];

foreach ($clientes as $nombre => $saldo) {
    if ($saldo < 0) $cuentas_a_revisar[] = $nombre . " (deudor) <br>";
    if ($saldo > 1000) $cuentas_a_revisar[] = $nombre . " (alto valor) <br>";
}

print_r($cuentas_a_revisar);
print "<br><br>";
/* Ejercicio 12: Inversión de Array Asociativo
Crea un array asociativo llamado paises_capitales donde las claves sean los países y los valores sean sus capitales (ej. 'España' => 'Madrid'). Añade al menos 4 pares.

Crea un array vacío llamado $capitales_paises_invertido.

Recorre el array paises_capitales usando foreach de manera que obtengas tanto la clave (país) como el valor (capital).

Dentro del bucle, invierte el orden de la clave y el valor y añádelo al nuevo array. Es decir, la capital debe convertirse en la clave y el país en el valor en el array $capitales_paises_invertido.

Muestra el array $capitales_paises_invertido para verificar que la inversión se haya realizado correctamente. */

$paises_capitales = [
    "España" => "Madrid",
    "Italia" => "Roma",
    "Francia" => "Paris",
    "Portugal" => "Lisboa"
];

$capitales_paises_invertido = [];
foreach ($paises_capitales as $pais => $capital) {
    $capitales_paises_invertido[$capital] = $pais . " - "; //Introducimos la capital como clave y el pais como valor.
}

print_r($capitales_paises_invertido);
print "<br><br>";
/* Ejercicio 13: Matriz y Bucle Anidado.
-Crea un array anidado llamado tablero que represente una cuadrícula $3 \times 3$ (una matriz). Llena cada celda con un string indicando su posición (ej. "A1", "A2", "A3" en la primera fila).

-Utiliza dos bucles for (uno anidado dentro del otro) para recorrer todas las celdas del tablero.

-Dentro del bucle interno, imprime el valor de la celda actual.

-Después de imprimir los valores de cada fila, agrega un salto de línea (<br>) para que la salida se vea como una matriz.
 */

$tablero = [
    ["A1", "A2", "A3"],
    ["B1", "B2", "B3"],
    ["C1", "C2", "C3"],
];
$lenght = count($tablero);
for ($f = 0; $f < $lenght; $f++) {
    for ($c = 0; $c < $lenght; $c++) {
        print $tablero[$f][$c] . " ";
    }
    print "<br>";
}
print "<br><br>";

/* Ejercicio 14: Gestión de Inventario Condicional (Array Asociativo Anidado)
Crea un array asociativo anidado llamado inventario. Las claves principales deben ser el ID del producto (ej. "P001") y los valores deben ser arrays asociativos con 'nombre', 'stock' (cantidad) y 'precio'. Añade al menos 5 productos.

Crea dos arrays vacíos: $pedidos_reposicion y $productos_caros.

Recorre el array inventario.

Aplica la siguiente lógica:

Si el 'stock' es menor que 10, añade el nombre del producto al array $pedidos_reposicion.

Si el 'precio' es mayor a 50 Y el 'stock' es mayor que 20, añade el ID del producto al array $productos_caros.

Muestra ambos arrays resultantes. */
$inventario = [
    "P001" => [
        "nombre" => "Calculadora",
        "stock" => 5,
        "precio" => 2.56
    ],
    "P002" => [
        "nombre" => "Mochila",
        "stock" => 2,
        "precio" => 12.56
    ],
    "P003" => [
        "nombre" => "Gorro",
        "stock" => 30,
        "precio" => 7.50
    ],
    "P004" => [
        "nombre" => "Altavoces",
        "stock" => 34,
        "precio" => 50.56
    ],
    "P005" => [
        "nombre" => "Teclado",
        "stock" => 21,
        "precio" => 60.56
    ]
];

$pedidos_reposicion = [];
$productos_caros = [];

// }
foreach ($inventario as $ID => $arrays) { //Recorremos el array mediante el campo "ID" y el valor "arrays" son los arrays anidados. 
    if ($arrays["stock"] < 10) { //Mediante los arrays internos de $inventario accedemos a los valores, por ejemplo stock, precio etc.
        $pedidos_reposicion[] = $arrays["nombre"];
    }

    if ($arrays["precio"] > 50 && $arrays["stock"] > 20) {
        $productos_caros[] = $ID;
    }
}
print "<br>";
print_r($pedidos_reposicion);
print "<br>";
print_r($productos_caros);

//Anido dos foreach el externo para recorrer el array externo y el array interno para recorrer clave-valor.
// foreach ($inventario as $ID => $arrays) {
//     print $ID."<br>";
//     foreach ($arrays as $key => $value) {
//         print $key.": ".$value."<br>"; 
//     }
//     print "<br>";
print "<br><br>";

/* Ejercicio 15: Concatenación Selectiva y Recorrido Inverso
Crea un array indexado llamado palabras con al menos 8 strings, alternando entre palabras cortas y largas.

Crea un string vacío llamado $frase_larga.

Recorre el array palabras desde el último elemento hasta el primero (recorrido inverso, usando for).

Dentro del bucle, utiliza una condición:

Si la longitud de la palabra es mayor o igual a 5 caracteres, concaténala (añádele un espacio al inicio) al string $frase_larga.

Muestra el string $frase_larga final. */

$palabras = ["Hola", "maquina", "uno", "escritorio", "mampara", "dos", "dinosaurio", "luna"];

$frase_larga = "";

$lenght = count($palabras);
for ($i = $lenght; $i > 0; $i--) {
    if (strlen($palabras[$i]) >= 5) $frase_larga .= "$palabras[$i] ";
}

echo "$frase_larga";
print "<br><br>";
/* 
Ejercicio 16: Cruce de Datos (Búsqueda Secuencial Anidada)
Crea un array asociativo llamado alumnos_clase donde la clave sea el ID del alumno (ej. "A101") y el valor sea su nombre. Incluye al menos 6 alumnos.

Crea otro array asociativo anidado llamado notas_parciales. Las claves principales deben ser el ID del alumno (el mismo que en el array anterior) y los valores deben ser un array indexado de 3 a 5 calificaciones numéricas (enteros del 0 al 10).

Crea un array vacío llamado $alumnos_promocion.

Recorre el array alumnos_clase. Dentro de este bucle, busca las notas correspondientes en el array notas_parciales usando el ID.

Calcula el promedio de cada alumno.

Aplica la condición: Si el promedio del alumno es mayor o igual a 7, añade el nombre completo del alumno (obtenido del primer array) al array $alumnos_promocion.

Muestra el array $alumnos_promocion. */

$alumnos_clase = [
    "A101" => "Raul",
    "A102" => "Alberto",
    "A103" => "Jimena",
    "A104" => "Carlos",
    "A105" => "Pepe",
    "A106" => "Jacinto"
];

$notas_parciales = [
    "A101" => [8, 7, 7, 9, 8],
    "A102" => [5, 7, 2, 1, 3],
    "A103" => [6, 7, 2, 1, 6],
    "A104" => [7, 8, 9, 7, 7],
    "A105" => [6, 6, 7, 1, 3],
    "A106" => [6, 3, 4, 7, 8]
];

$alumnos_promocion = [];

foreach ($alumnos_clase as $id => $alumno) {
    $notasDelAlumno = $notas_parciales[$id]; //Guardamos el array del alumno.

    $sumAlumno = 0;
    $contAlumno = 0;
    foreach ($notasDelAlumno as $notas) { //Recorro el array del alumno.
        $sumAlumno += $notas;  //Hago un sumatorio de las notas del alumno.
        $contAlumno++; //Hago un contador para saber el numero de asignaturas.
    }
    $mediaAlumno = $sumAlumno / $contAlumno;
    print "El alumno $alumno tiene una media de $mediaAlumno.<br>";

    if ($mediaAlumno >= 7) $alumnos_promocion[] = $alumno;
}
print "<br>";

print_r($alumnos_promocion);
print "<br><br>";

/* Ejercicio 19: Función de Filtrado por Mínimo y Máximo
Crea una función llamada filtrar_rango_precios.

Esta función debe aceptar tres argumentos:

Un array asociativo llamado $productos (con claves como 'nombre' y 'precio').

Un valor $precio_minimo.

Un valor $precio_maximo.

Dentro de la función, recorre el array $productos.

Aplica la condición: Si el 'precio' de un producto es mayor o igual al $precio_minimo Y menor o igual al $precio_maximo, el producto debe ser añadido a un nuevo array.

La función debe retornar el nuevo array filtrado.

Fuera de la función, crea un array de productos de ejemplo y llama a la función para encontrar los productos entre $15 y $50. Muestra el array resultante. */

function filtrar_rango_precios($productos, $precio_minimo, $precio_maximo)
{
    $arrayFiltrado = [];
    foreach ($productos as $producto => $precioPro) {
        if ($precio_minimo < $precioPro && $precio_maximo > $precioPro) $arrayFiltrado[$producto] = $precioPro;
    }
    return $arrayFiltrado;
}

$productos = [
    "Monitor" => "300",
    "PC" => "2500",
    "Laptop" => "1250",
    "Altavoces" => "250",
    "Auriculares" => "125",
];

$precio_minimo = 1000;
$precio_maximo = 3000;

print_r(filtrar_rango_precios($productos, $precio_minimo, $precio_maximo));
print "<br><br>";

/* Ejercicio 20: Función para Evaluar Múltiples Criterios de Usuarios
Crea una función llamada evaluar_acceso_usuario.

Esta función debe aceptar tres argumentos:

Un array asociativo $datos_usuario (con claves como 'rol' y 'activo' - booleano).

Un string $rol_requerido.

Un booleano $debe_estar_activo.

Dentro de la función, usa la lógica condicional para verificar si el usuario cumple con todos los criterios:

Si el 'rol' del usuario coincide con $rol_requerido.

Y si el estado 'activo' del usuario coincide con $debe_estar_activo.

La función debe retornar el booleano true si el usuario cumple ambas condiciones, y false en caso contrario.

Fuera de la función, crea al menos tres arrays de prueba para diferentes usuarios. Llama a la función para cada uno y muestra un mensaje indicando si el usuario tiene acceso o no (ej. "Usuario X tiene acceso: Sí/No"). */

function evaluar_acceso_usuario($datos_usuario, $rol_requerido, $debe_estar_activo)
{
    foreach ($datos_usuario as $rol => $boolean) {
        if (in_array($rol, $rol_requerido) && ($debe_estar_activo == $boolean)) {
            print "Usuario $rol tiene acceso. <br>";
        } else {
            print "Usuario $rol no tiene acceso. <br>";
        }
    }
}

$datos_usuario1 = [
    "Admin" => true,
    "Editor" => true,
    "Colaborador" => false,
    "Suscriptor" => false,
    "Miembro" => false
];
$rol_requerido = ["Admin", "Editor", "Colaborador", "Suscriptor", "Miembro"];
$debe_estar_activo1 = true;

$datos_usuario2 = [
    "Admin" => true,
    "Editor" => true,
    "Colaborador" => true,
    "Suscriptor" => false,
    "Miembro" => false
];
$debe_estar_activo2 = false;

$datos_usuario3 = [
    "Admin" => true,
    "Editor" => true,
    "Colaborador" => true,
    "Suscriptor" => true,
    "Miembro" => false
];
$debe_estar_activo3 = true;

// evaluar_acceso_usuario($datos_usuario1,$rol_requerido,$debe_estar_activo1);
evaluar_acceso_usuario($datos_usuario2, $rol_requerido, $debe_estar_activo2);
// evaluar_acceso_usuario($datos_usuario3,$rol_requerido,$debe_estar_activo3);
print "<br><br>";

/* Ejercicio 21: Conversión de Temperatura con Validación
Crea una función llamada convertir_temperatura.
Esta función debe aceptar dos argumentos:
    Un valor numérico $temperatura_valor.
    Un string $unidad_origen (que puede ser "C" para Celsius o "F" para Fahrenheit).
Dentro de la función, aplica la lógica condicional para lo siguiente:
    Si la $unidad_origen es "C", convierte la temperatura a Fahrenheit. (Fórmula: $F = C \times 9/5 + 32$).
    Si la $unidad_origen es "F", convierte la temperatura a Celsius. (Fórmula: $C = (F - 32) \times 5/9$).
    Si la $unidad_origen no es ni "C" ni "F", la función debe retornar un string de error (ej. "Unidad no válida").
La función debe retornar el valor numérico convertido o el mensaje de error.
Fuera de la función, llama a la función tres veces: una con valor en Celsius, una con valor en Fahrenheit, y una con una unidad inválida. Muestra los tres resultados. */

function convertir_temperatura($temperatura_valor, $unidad_origen)
{
    if (strtolower($unidad_origen) == "c") {
        $f = $temperatura_valor * 9 / 5 + 32;
        echo "La conversion de celsius a fahrenheit son $f";
    } elseif (strtolower($unidad_origen) == "f") {
        $c = ($temperatura_valor - 32) * 5 / 9;
        echo "La conversion de fahrenheit a celsius son $c";
    } else {
        echo "Temperatura no valida.";
    }
}

convertir_temperatura(25, "c");
// convertir_temperatura(75,"f");
//convertir_temperatura(15,"w");
print "<br><br>";
/* Ejercicio 22: Generación de Reporte y Totalización Dinámica
-Crea una función llamada generar_reporte_ventas.
-Esta función debe aceptar un único argumento: un array anidado llamado $datos_ventas. Cada elemento debe ser una venta con claves como 'producto', 'cantidad', y 'precio_unitario'.
-Dentro de la función, recorre el array y calcula el total de la venta para cada producto (cantidad * precio_unitario).
-Crea y retorna un nuevo array asociativo llamado $resumen_ventas. La clave de este nuevo array debe ser el nombre del producto, y el valor debe ser la suma total acumulada de las ventas (ingresos) de ese producto en todo el $datos_ventas.
-Fuera de la función, crea un array de ventas de prueba (asegúrate de incluir varios productos repetidos) y llama a la función. Muestra el resumen final. */

function generar_reporte_ventas($datos_ventas)
{
    $arrayProducto = $datos_ventas["producto"];
    $arrayCantidad = $datos_ventas["cantidad"];
    $arrayPrecio_und = $datos_ventas["precio_und"];
    $resumenVentas = [];
    for ($f = 0; $f < count($arrayProducto); $f++) {
        $producto = $arrayProducto[$f];
        $totalVentas = 0;
        $totalVentas = $arrayCantidad[$f] * $arrayPrecio_und[$f];
        $resumenVentas[$producto] = $totalVentas;
    }
    return $resumenVentas;
}

$datos_ventas = [
    "producto" => ["puerta", "armario", "estanteria", "escritorio"],
    "cantidad" => [23, 45, 55, 67],
    "precio_und" => [123, 45, 67, 98]
];

$arrayDatos_ventas = generar_reporte_ventas($datos_ventas);

print_r($arrayDatos_ventas);
print "<br><br>";
/* Ejercicio 23: Desanidamiento y Validación de Estructura de Datos
Crea una función llamada aplanar_y_validar.

Esta función debe aceptar un único argumento: un array anidado llamado $datos_usuarios_por_depto. La clave principal es el nombre del departamento y el valor es un array indexado de usuarios, donde cada usuario es un array asociativo con claves como 'ID', 'nombre', y 'status' (ej. "activo", "inactivo", "pendiente").

Dentro de la función:

Crea un array vacío llamado $usuarios_filtrados.

Recorre el array $datos_usuarios_por_depto con un bucle anidado (uno para departamentos, otro para usuarios).

Aplica la condición: Solo si el 'status' del usuario es distinto de "inactivo", añádelo al array $usuarios_filtrados.

Al añadir el usuario a $usuarios_filtrados, añádele una nueva clave llamada 'departamento' con el nombre del departamento al que pertenece.

La función debe retornar el array $usuarios_filtrados (una lista plana de todos los usuarios activos y pendientes, con su departamento asignado).

Fuera de la función, crea la estructura de datos de prueba y llama a la función. Muestra el array resultante. */

function aplanarYvalidar($datos_usuarios_depto)
{
    $usuarios_filtrados = [];
    foreach ($datos_usuarios_depto as $nombreDepartamento => $usuarios) {

        foreach ($usuarios as $usuario_key => $datos) {
            if ($datos["Status"] !== "inactivo") {
                $usuarios_filtrados_aux = $datos;
                $usuarios_filtrados_aux["departamento"] = $nombreDepartamento;
                $usuarios_filtrados_aux["Nombre"] = $datos["Nombre"];
                $usuarios_filtrados[] = [
                    "usuario" => $usuario_key,
                    "Datos" => $usuarios_filtrados_aux
                ];
            }
        }
    }
    return $usuarios_filtrados;
}

$datos_usuarios_depto = [
    "TIC" => [
        "Usuario-1" => [
            "ID" => 123,
            "Nombre" => "Raul",
            "Status" => "activo"
        ],
        "Usuario-2" => [
            "ID" => 456,
            "Nombre" => "Jose",
            "Status" => "inactivo"
        ]
    ],
    "Finanzas" => [
        "Usuario-3" => [
            "ID" => 789,
            "Nombre" => "Juan",
            "Status" => "pendiente"
        ],
        "Usuario-4" => [
            "ID" => 101,
            "Nombre" => "Borja",
            "Status" => "activo"
        ]
    ],
    "RRHH" => [
        "Usuario-5" => [
            "ID" => 202,
            "Nombre" => "Marta",
            "Status" => "inactivo"
        ]
    ]
];

print_r(aplanarYvalidar($datos_usuarios_depto));
print "<br><br>";

/* Ejercicio 24: Búsqueda Condicional y Creación de Mensaje Dinámico
Crea una función llamada buscar_y_notificar_tarea.

Esta función debe aceptar dos argumentos:

Un array asociativo anidado llamado $tareas_pendientes. La clave principal es el ID de la tarea y el valor es un array con claves como 'responsable', 'fecha_limite', y 'prioridad'.

Un string $responsable_a_buscar.

Dentro de la función:

Crea un string de mensaje vacío llamado $mensaje_notificacion.

Recorre el array $tareas_pendientes.

Aplica la condición: Si el valor de 'responsable' coincide con $responsable_a_buscar Y la 'prioridad' es igual a "Alta", concatena al $mensaje_notificacion un mensaje de alerta que incluya el ID de la tarea y la fecha límite.

La función debe retornar el string $mensaje_notificacion final. Si no se encuentran tareas, retorna un mensaje de "Sin tareas de alta prioridad".

Fuera de la función, crea el array de tareas de prueba. Llama a la función para un responsable que tiene tareas de alta prioridad y para otro que no. Muestra ambos resultados. */

function buscaYnotificarTarea($tareas_pendientes, $responsableAbuscar)
{
    $mensaje_notificacion = "";
    $sinPrioridad = false;
    foreach ($tareas_pendientes as $tarea => $datos) {
        if (($datos["responsable"] == $responsableAbuscar) && $datos["prioridad"] == "Alta") {
            $fechaLimite = $datos["fecha_limite"];
            $mensaje = "Tarea:$tarea - Fecha Limite:$fechaLimite<br>";
            $mensaje_notificacion .= $mensaje;
            $sinPrioridad = true;
        }
    }
    if ($sinPrioridad) return $mensaje_notificacion;
    if (!$sinPrioridad) echo "No hay tareas con prioriad alta.";
}

$tareas_pendientes = [
    "001A" => [
        "responsable" => "Raul",
        "fecha_limite" => "20/10/2025",
        "prioridad" => "Alta"
    ],
    "032B" => [
        "responsable" => "Jesus",
        "fecha_limite" => "31/11/2025",
        "prioridad" => "Normal"
    ],
    "056C" => [
        "responsable" => "Juan",
        "fecha_limite" => "15/12/2025",
        "prioridad" => "Baja"
    ],
    "078D" => [
        "responsable" => "Raul",
        "fecha_limite" => "22/10/2025",
        "prioridad" => "Alta"
    ],
];

$responsableAbuscar = "Raul";

print buscaYnotificarTarea($tareas_pendientes, $responsableAbuscar);
print "<br><br>";

/* Ejercicio 25: Consolidación y Verificación de Duplicados en Reporte
Crea una función llamada consolidar_inventario_seguro.

Esta función debe aceptar dos argumentos:

Un array asociativo llamado $listado_inventario (con claves como el nombre del producto y un array interno con 'precio' y 'cantidad').

Un array asociativo llamado $inventario_adicional con la misma estructura.

Dentro de la función:

Recorre ambos arrays para unir (consolidar) todos los productos en un único array de retorno.

Aplica la lógica condicional: Si un producto de $inventario_adicional ya existe en el $listado_inventario (es decir, tienen la misma clave/nombre), suma la 'cantidad' de ese producto, pero mantén el 'precio' original del $listado_inventario.

La función debe retornar el array de inventario consolidado y actualizado.

Fuera de la función, crea dos arrays de inventario de prueba (uno debe tener productos que se repitan en el otro). Llama a la función y muestra el array final. */

function consolidarInventarioSeguro($listado_inventario, $inventario_adicional)
{
    foreach ($listado_inventario as $producto => $datos) {
        if (array_key_exists($producto, $inventario_adicional)) { // Si el producto existe en ambos arrays:
            $datosInventarioAdicional = $inventario_adicional[$producto]; //Accedo al array $inventario_adicional para guardar los arrays asociativos de esos productos mediante las claves del array $listado_inventario
            $sumStock = $datos["cantidad"] + $datosInventarioAdicional["cantidad"]; //Sumo las cantidades de ambos productos de los diferentes arrays.
            $listado_inventario[$producto]["cantidad"] = $sumStock; //Actualizo la cantidad en stock de ambos productos en el array $listado_inventario.
        }
    }
    foreach ($inventario_adicional as $productoAd => $datosAd) {
        if (!array_key_exists($productoAd, $listado_inventario)) { //Si el producto no existe en el array $listado_inventario: 
            $listado_inventario[$productoAd] = $datosAd; //Añado el campo producto y el valor array asociativo del producto.
        }
    }
    return $listado_inventario;
}

$listado_inventario = [
    "Pantalla" => [
        "precio" => 25,
        "cantidad" => 60
    ],
    "Altavoces" => [
        "precio" => 45,
        "cantidad" => 27
    ],
    "Ordenador" => [
        "precio" => 2300,
        "cantidad" => 87
    ],
    "Escritorio" => [
        "precio" => 235,
        "cantidad" => 17
    ],
];

$inventario_adicional = [
    "Pantalla" => [
        "precio" => 25,
        "cantidad" => 60
    ],
    "Auriculares" => [
        "precio" => 45,
        "cantidad" => 27
    ],
    "Ordenador" => [
        "precio" => 2300,
        "cantidad" => 87
    ],
    "DAC" => [
        "precio" => 235,
        "cantidad" => 17
    ],
];

print_r(consolidarInventarioSeguro($listado_inventario, $inventario_adicional));
print "<br><br>";

/* Ejercicio 26: Simulación de Descuentos con Múltiples Reglas
Crea una función llamada aplicar_descuento_complejo.

Esta función debe aceptar tres argumentos:

Un array asociativo $productos_carrito (clave: nombre, valor: array con 'precio_base', 'cantidad', y 'categoria').

Un valor numérico $descuento_global (porcentaje, ej., 0.10 para 10%).

Un string $categoria_promo (la categoría que recibe un descuento extra).

Dentro de la función, recorre el array $productos_carrito.

Para cada producto, calcula el precio final aplicando las siguientes reglas de descuento:

Regla 1 (Condicional): Si la 'cantidad' de un producto es mayor o igual a 5, aplica un descuento fijo del 15% solo a ese producto (y no el global).

Regla 2 (Condicional Anidado): Si el producto no cumplió la Regla 1, pero su 'categoria' coincide con $categoria_promo, aplica el $descuento_global más un 5% adicional.

Regla 3 (Por Defecto): Si el producto no cumplió ninguna de las reglas anteriores, aplica solo el $descuento_global.

La función debe retornar un nuevo array que contenga, para cada producto, el nombre y el precio final calculado.

Fuera de la función, crea un carrito de prueba y llama a la función con un descuento global del 10% y una categoría en promoción. Muestra el array resultante. */

function aplicar_descuento_complejo($productos_carrito, $descuento_global, $categoria_promo)
{
    $productosDto = [];
    foreach ($productos_carrito as $producto => $datos) {
        if ($datos["cantidad"] >= 5) {
            print "Entro 1er if $producto<br>";
            $dto15 = $datos["precio_base"] - ($datos["precio_base"] * 0.15);
            $productosDto[] = [$producto, number_format($dto15, 2, ".", "")];
            continue;
        } else if ($datos["categoria"] == $categoria_promo) {
            print "Entro 2er if $producto<br>";
            $dtoGlobal5 = $datos["precio_base"] - ($datos["precio_base"] * $descuento_global) + ($datos["precio_base"] * 0.05);
            $productosDto[] = [$producto, number_format($dtoGlobal5, 2, ".", "")];
            continue;
        } else {
            print "Entro en el else $producto<br>";
            $dtoGlobal = $datos["precio_base"] - ($datos["precio_base"] * $descuento_global);
            $productosDto[] = [$producto, number_format($dtoGlobal, 2, ".", "")];
        }
    }
    return $productosDto;
}

$productos_carrito = [
    "leche" => [
        "precio_base" => 2.45,
        "cantidad" => 7,
        "categoria" => 'lacteos'
    ],
    "oregano" => [
        "precio_base" => 5.45,
        "cantidad" => 3,
        "categoria" => 'especias'
    ],
    "jamon" => [
        "precio_base" => 2.45,
        "cantidad" => 1,
        "categoria" => 'embutidos'
    ],
    "garbanzos" => [
        "precio_base" => 1.45,
        "cantidad" => 3,
        "categoria" => 'legumbres'
    ],
];
$descuento_global = 0.10;
$categoria_promo = "embutidos";
print_r(aplicar_descuento_complejo($productos_carrito, $descuento_global, $categoria_promo));

print "<br><br>";
/* Ejercicio 27: Validación de Datos con Estructura de Retorno Dual
Crea una función llamada validar_y_clasificar_pedidos.

Esta función debe aceptar un único argumento: un array anidado llamado $pedidos_recibidos. Cada elemento es un pedido con claves como 'id_pedido', 'monto_total', y 'estado_pago' (ej. "pagado", "pendiente", "fallido").

Dentro de la función:

Crea un array vacío llamado $pedidos_validos.

Crea un array vacío llamado $pedidos_pendientes_criticos.

Recorre el array $pedidos_recibidos.

Aplica la lógica condicional:

Si el 'estado_pago' es "pagado" Y el 'monto_total' es mayor que 100, añade el 'id_pedido' al array $pedidos_validos.

Si el 'estado_pago' es "pendiente" Y el 'monto_total' es mayor que 500, añade el 'id_pedido' al array $pedidos_pendientes_criticos.

La función debe retornar un único array asociativo que contenga los dos arrays generados: ['validos' => $pedidos_validos, 'criticos' => $pedidos_pendientes_criticos].

Fuera de la función, crea el array de pedidos de prueba. Llama a la función y muestra el array de retorno, verificando ambas categorías. */

function validarYclasificarPedidos($pedidosRecibidos)
{
    $pedidos_validos = [];
    $pedidos_pendientes_criticos = [];
    foreach ($pedidosRecibidos as $pedido) {
        if (($pedido["estado_pago"] == "pagado") && ($pedido["monto_total"] > 100)) {
            $pedidos_validos[] = $pedido["id_pedido"];
        }
        if (($pedido["estado_pago"] == "pendiente") && ($pedido["monto_total"] > 500)) {
            $pedidos_pendientes_criticos[] = $pedido["id_pedido"];
        }
    }
    return  [
        "validos" => $pedidos_validos,
        "criticos" => $pedidos_pendientes_criticos
    ];
}



$pedidosRecibidos = [
    ['id_pedido' => 'P101', 'monto_total' => 50.00,  'estado_pago' => 'pagado'],
    ['id_pedido' => 'P102', 'monto_total' => 150.00, 'estado_pago' => 'pagado'],
    ['id_pedido' => 'P103', 'monto_total' => 600.00, 'estado_pago' => 'pendiente'],
    ['id_pedido' => 'P104', 'monto_total' => 300.00, 'estado_pago' => 'pendiente'],
    ['id_pedido' => 'P105', 'monto_total' => 1200.00, 'estado_pago' => 'pagado'],
    ['id_pedido' => 'P106', 'monto_total' => 99.99,  'estado_pago' => 'pagado'],
    ['id_pedido' => 'P107', 'monto_total' => 700.00, 'estado_pago' => 'fallido']
];

$reporte = validarYclasificarPedidos($pedidosRecibidos);

echo "<h2>Reporte de Clasificación de Pedidos</h2>";
print_r($reporte);
