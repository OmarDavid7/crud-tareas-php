<?php
require("./db/conexion.php");

//verificamos que se hizo el post en editar.php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //limpiamos las variables
    $id = trim($_POST['id']);
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);

    //verificamos que no esten vacios los campos
    if(empty($titulo) || empty($descripcion)){
        header("Location: index.php?error=1"); 
        exit();
    }else{
        try {
            $sql = "UPDATE tareas SET titulo=?, descripcion=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$titulo, $descripcion, $id]); 
            header("Location: index.php");
            exit(); 
        } catch (PDOException $e) {
            echo "Error al actualizar el registro..." .$e->getMessage();
        }
    }


}
