<?php
require_once "config.php";
include "header.php";


echo "<h2 class='text-center shadow-sm p-3 mb-5 bg-body-tertiary rounded'>Lista de productos</h2>";


// Se ha conectado a la base de datos
$consulta = "SELECT * FROM productos";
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
echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>";
foreach ($productos as $p) {
    #echo $p["id"] . " - " . $p["Nombre"] . " - " . $p["Precio"] . "<br>";
    // Otra forma de mostrar los datos en una tabla HTML
    #echo "<tr>";
    #echo "<td>";
    #echo $p["id"];
    #echo "</td>";
    #echo "<td>";
    #echo $p["Nombre"];
    #echo "</td>";
    #echo "<td>";
    #echo $p["Precio"];
    #echo "</td>";
    #echo "<td>";
    #echo $p["Stock"];
    #echo "</td>";
    #echo "</tr>";
    // Forma simplificada de mostrar los datos en una tabla HTML
    echo "<tr>";
    echo "<td>" . $p["id"] . "</td>";
    echo "<td>" . $p["Nombre"] . "</td>";
    echo "<td>" . $p["Precio"] . "</td>";
    echo "<td>" . $p["Stock"] . "</td>";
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
                <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmar eliminación</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estas seguro de que quieres eliminar el producto?</p>
                <input type="hidden" id="idProducto" name="id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Eliminar</button>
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
<?php include "footer.php"; ?>