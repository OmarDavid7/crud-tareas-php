<?php
require("./db/conexion.php");
include("./header.php");

//verificamos si el id existe
if(!isset($_GET['id'])){
    header("Location: index.php");
    exit(); 
}

$id = $_GET['id']; 

//realizamos la consulta a la base de datos 
try {
    $sql = "SELECT * FROM tareas WHERE id=?"; 
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    //guardamos el dato consultado en una variable
    $tarea = $stmt->fetch(PDO::FETCH_ASSOC); 
} catch (PDOException $e) {
    echo "Error al recibir la información de la basde de datos..." .$e->getMessage();
}


?>

<div class="text-center mt-4">
    <h2 class="text-white">Editar Tareas</h2>
</div>
<div class="row mt-5">
    <!--primera columna-->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="actualizar.php" method="post" class="text-center">
                    <input type="hidden" name="id" value="<?= $tarea['id'] ?>">
                    <label>Título de la tarea
                        <input type="text" name="titulo" class="form-control mb-3" value="<?= htmlspecialchars($tarea['titulo']) ?>">
                    </label>
                    <label>Descripción
                        <input type="text" name="descripcion" class="form-control mb-3" value="<?= htmlspecialchars($tarea['descripcion']) ?>">
                    </label>
                    <div class="d-flex justify-content-center gap-2">
                        <input type="submit" class="btn btn-primary" value="Actualizar" name="actualizar">
                        <a href="index.php" class="btn btn-danger">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("./footer.php") ?>