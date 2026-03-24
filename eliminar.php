<?php

require("./db/conexion.php");

//verificamos si existe el id
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    //eliminamos la tarea 
    $sql = "DELETE FROM tareas WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]); 
    header("Location: index.php");
    exit(); 
} catch (PDOException $e) {
    "Error al eliminar un registro de la base de datos..." .$e->getMessage(); 
}
