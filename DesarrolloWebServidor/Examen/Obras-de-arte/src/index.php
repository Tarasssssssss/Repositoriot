<?php
require_once "config.php";


echo "<h2 class='text-center shadow-sm p-3 mb-5 bg-body-tertiary rounded'>Lista de obras de arte</h2>";
include "header.php";
$consulta = "SELECT * FROM obras";
$smt = $pdo->prepare($consulta);
$smt->execute();

echo "<style>
        table {
            font-family: Arial, sans-serif;
        }
        th {
            background-color: gray;
        }
        </style>";
$productos = $smt->fetchAll();

echo "<table class='table table-success table-striped'>";
echo "<tr><th>ID</th><th>Titulo</th><th>Autor</th><th>Año</th><th>Tipo</th><th>Ubicación</th><th>Opciones</th></tr>";
foreach ($productos as $p) {
    echo "<tr>";
    echo "<td>" . $p["id"] . "</td>";
    echo "<td>" . $p["titulo"] . "</td>";
    echo "<td>" . $p["autor"] . "</td>";
    echo "<td>" . $p["anio_creacion"] . "</td>";
    echo "<td>" . $p["tipo"] . "</td>";
    echo "<td>" . $p["ubicacion"] . "</td>";
    echo "<td>
    <a class='btn btn-sm btn-ifo' href='editar.php?id=" . $p['id'] . "' style='margin-right: 8px;'>✏️Editar</a>";
    echo "<button class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#juanito' data-id='" . $p['id'] . "'> 🗑️Eliminar</button>";
    echo "</td>";
    echo "</tr>";
}
echo "</table>";


?>
<!DOCTYPE html>

<body>
        <div class="modal fade" id="juanito" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="eliminar.php " method="post">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Ordenar por:</h1>
                    </div>
                    <div class="modal-footer">
                        <select name="" id="">
                            <option value="id">id</option>
                            <option value="titulo">Titulo</option>
                            <option value="autor">Autor</option>
                            <option value="anio">Año</option>
                            <option value="ubicacion">Ubicacion</option>
                        </select>
                        <button type="submit" class="btn btn-danger" href='index.php?id=" . $p[' id'] . ">Enviar</button>
            </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

