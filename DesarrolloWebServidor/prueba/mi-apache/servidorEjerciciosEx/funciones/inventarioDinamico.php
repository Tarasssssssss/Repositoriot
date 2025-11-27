<?php
$inventario = [
    [
        'nombre' => 'Laptop Gamer Pro',
        'categoria' => 'todas',
        'precio' => 1500.99,
        'stock' => 15
    ],
    [
        'nombre' => 'Escritorio',
        'categoria' => 'todas',
        'precio' => 85.50,
        'stock' => 50
    ],
    [
        'nombre' => 'Monitor 4K 27"',
        'categoria' => 'todas',
        'precio' => 450.00,
        'stock' => 20
    ],
    [
        'nombre' => 'Estanteria',
        'categoria' => 'todas',
        'precio' => 35.75,
        'stock' => 100
    ]
];


function filtrarInventario($inventario, $arrayFiltros)
{
    $arrayAux = [];
    foreach ($inventario as $producto) {
        if ($arrayFiltros[0] == "todas" && ($producto["categoria"] == "todas")) {
            if ($arrayFiltros[1] < $producto["precio"]) {
                $arrayAux [] = $producto;
            }
        } elseif ($arrayFiltros[0] == "electronica" && ($producto["categoria"] == "electronica")) {
            if ($arrayFiltros[1] < $producto["precio"]) {
                $arrayAux [] = $producto;
            }
        }
    }
    return $arrayAux;
}

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["categoria"]) && isset($_GET["precio_min"]) && isset($_GET["orden"])) {
    $categoria = htmlspecialchars($_GET["categoria"]);

    if (!empty($_GET["precio_min"]))  $precio_min = htmlspecialchars($_GET["precio_min"]);
    else $precio_min = 0;

    $orden = htmlspecialchars($_GET["orden"]);

    $arrayFiltros = [$categoria, $precio_min];

    $arrayFiltradoCategoriaPrecio = filtrarInventario($inventario, $arrayFiltros);

    $campo_a_ordenar = $orden;
}

$comparador = function ($a, $b) use ($campo_a_ordenar) {
    
    return $b[$campo_a_ordenar] <=> $a[$campo_a_ordenar];
};

usort($arrayFiltradoCategoriaPrecio, $comparador);

?>
<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
</head>

<body>
    <form method="GET">
        <h2>Filtro de Inventario</h2>
        <label for="categoria">Categoría:</label>
        <select name="categoria">
            <option value="todas">Todas</option>
            <option value="electronica">Electrónica</option>
        </select>

        <label for="precio_min">Precio Mínimo:</label>
        <input type="number" name="precio_min" step="0.01">

        <label for="orden">Ordenar por:</label>
        <select name="orden">
            <option value="nombre">Nombre</option>
            <option value="precio">Precio</option>
            <option value="stock">Stock</option>
        </select>

        <button type="submit">Aplicar Filtros</button>
    </form>
</body>

</html>

<?php
print "<h1>PRODUCTOS FILTRADOS</h1>";
foreach ($arrayFiltradoCategoriaPrecio as $producto) {
    print_r($producto); 
    print "<br>";
}
?>