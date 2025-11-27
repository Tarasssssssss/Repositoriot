<?php
require_once "config1.php";


echo "<h2 class='text-center shadow-sm p-3 mb-5 bg-body-tertiary rounded'>Lista de obras de arte</h2>";
include "header.php";
// Se ha conectado a la base de datos
$consulta = "SELECT * FROM machismos_table";
# Se prepara la consulta
$smt = $pdo->prepare($consulta);
# Se ejecuta la consulta
$smt->execute();

# Se obtienen los resultados
echo "<style>
        table {
            font-family: Arial, sans-serif;
        }
        th {
            background-color: gray;
        }
        </style>";
$productos = $smt->fetchAll();

# Se muestran los resultados
echo "<table class='table table-success table-striped'>";
echo "<tr><th>ID</th><th>Descripcion</th><th>Contexto</th><th>Gravedad</th></tr>";
foreach ($productos as $p) {
    echo "<tr>";
    echo "<td>" . $p["id"] . "</td>";
    echo "<td>" . $p["descripcion"] . "</td>";
    echo "<td>" . $p["contexto"] . "</td>";
    echo "<td>" . $p["gravedad"] . "</td>";
    echo "<td>
    <a class='btn btn-sm btn-ifo' href='editar.php?id=" . $p['id'] . "' style='margin-right: 8px;'>✏️Editar</a>";
    echo "<button class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#juanito' data-id='" . $p['id'] . "'> 🗑️Eliminar</button>";
    //<a class='btn btn-sm btn-warning' href='eliminar.php?id=". $p['id']."'}>🗑️ Eliminar</a>
    echo "</td>";
    echo "</tr>";
    
}
echo "</table>";


?>
<!-- Modal -->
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
                    <option value="descripcion">Descripcion</option>
                    <option value="contexto">Contexto</option>
                    <option value="gravedad">Gravedad</option>
                </select>
                <button type="submit" class="btn btn-danger" href='editar.php?id=" . $p['id'] . ">Enviar</button>
            </div>
            </form>
        </div>
    </div>
</div>
<script>
    const modal = document.getElementById("juanito");
    modal.addEventListener('show.bs.modal', function(event){
        const boton = event.relatedTarget;
        const idProducto = boton.getAttribute('data-id');
        const input = document.getElementById('idProducto');
        input.value = idProducto;
    });
</script>
