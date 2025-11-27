<?php
require_once "config.php";

$contexto = "Todos";
$gravedad = "Todas";
$consulta = "SELECT * FROM machismos_table";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $contexto = $_POST["contexto"];
    $gravedad = $_POST["gravedad"];
    if($contexto == "Todos" && $gravedad == "Todas"){
        $consulta = "SELECT * FROM machismos_table";
    }elseif($contexto == "Todos"){
        $consulta = "SELECT * FROM machismos_table WHERE gravedad LIKE '$gravedad'";
    }elseif($gravedad == "Todas"){
        $consulta = "SELECT * FROM machismos_table WHERE contexto LIKE '$contexto'";
    }else{
        /* contexto y gravedad son ambos distintos de Todos/Todas */
        $consulta = "SELECT * FROM machismos_table WHERE gravedad LIKE '$gravedad' and contexto LIKE '$contexto'";
    }
}





$stmt = $pdo->prepare($consulta);

$stmt->execute(); 

$micro = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body style="margin: 20px 50px;">
    <h1 class="mb-4">Micromachismos</h1>


    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Contexto</th>
                <th>Gravedad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($micro as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['descripcion'] ?></td>
                    <td><?= $p['contexto'] ?></td>
                    <td><?= $p['gravedad'] ?></td>
                 
                    <td>
                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">✏️ Editar</a>
                        <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


   <form method="post" class="row g-3 mb-4">

    <div class="col-md-3">
        <label class="form-label">Contexto</label>
        <select name="contexto" class="form-select">
            <option value="Todos">Todos</option>
            <option value="hogar"   <?= isset($_POST['contexto']) && $_POST['contexto']=="hogar" ? "selected" : "" ?>>Hogar</option>
            <option value="trabajo" <?= isset($_POST['contexto']) && $_POST['contexto']=="trabajo" ? "selected" : "" ?>>Trabajo</option>
            <option value="escuela" <?= isset($_POST['contexto']) && $_POST['contexto']=="escuela" ? "selected" : "" ?>>Escuela</option>
            <option value="redes"   <?= isset($_POST['contexto']) && $_POST['contexto']=="redes" ? "selected" : "" ?>>Redes</option>
            <option value="ocio"    <?= isset($_POST['contexto']) && $_POST['contexto']=="ocio" ? "selected" : "" ?>>Ocio</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Gravedad</label>
        <select name="gravedad" class="form-select">
            <option value="Todas">Todas</option>
            <option value="baja"  <?= isset($_POST['gravedad']) && $_POST['gravedad']=="baja"  ? "selected" : "" ?>>Baja</option>
            <option value="media" <?= isset($_POST['gravedad']) && $_POST['gravedad']=="media" ? "selected" : "" ?>>Media</option>
            <option value="alta"  <?= isset($_POST['gravedad']) && $_POST['gravedad']=="alta"  ? "selected" : "" ?>>Alta</option>
        </select>
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100" type="submit">Filtrar</button>
    </div>
</form>

</body>

</html>