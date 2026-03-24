<?php

require("./db/conexion.php");

//recibimos la peticion y verificar que existe 
if (isset($_POST['crear'])) {
    //limpiamos los campos 
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);

    //validamos que los campos no esten vacios
    if (empty($titulo) || empty($descripcion)) {
        header("Location: index.php?error=1");
        exit();
    } else {
        try {

            //Verificar si la tabla está vacía
            $sqlCheck = "SELECT COUNT(*) as total FROM tareas";
            $stmtCheck = $conn->query($sqlCheck);
            $result = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($result['total'] == 0) {
                //Reiniciar AUTO_INCREMENT
                $conn->exec("ALTER TABLE tareas AUTO_INCREMENT = 1");
            }


            $sql = "INSERT INTO tareas (titulo, descripcion) VALUES (?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$titulo, $descripcion]);
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            echo "Error al ingresar un registro a la base de datos" . $e->getMessage();
        }
    }
}
