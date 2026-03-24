<?php
require("./db/conexion.php");
include("./header.php");

//consulta SELECT a la base de datos
$sql = "SELECT * FROM tareas ORDER BY id ASC"; 
$stmt = $conn->prepare($sql); 
$stmt->execute();

//guardamos los datos en una variable
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC); 

?>

<div class="text-center mt-4">
    <h2 class="text-white">Lista de Tareas</h2>
</div>
<div class="row mt-5">
    <!--primera columna-->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <form action="crear.php" method="post" class="text-center">
                    <input type="hidden" name="id">
                    <label>Título de la tarea
                        <input type="text" name="titulo" class="form-control mb-3">
                    </label>
                    <label>Descripción
                        <input type="text" name="descripcion" class="form-control mb-3">
                    </label>
                    <div class="d-flex justify-content-center">
                        <input type="submit" class="btn btn-primary" value="Crear tarea" name="crear">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--segunda columna-->
    <div class="col-md-8 text-center">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Título</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($resultados as $result){ ?>
                        <tr>
                            <td><?= $result['id'] ?></td>
                            <td><?= htmlspecialchars($result['titulo']) ?></td>
                            <td><?= htmlspecialchars($result['descripcion']) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $result['id'] ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="eliminar.php?id=<?= $result['id'] ?>" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>