<?php

use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

//cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/../'); 
$dotenv->load();

$servername = $_ENV['DB_HOST'];
$dbname     = $_ENV['DB_NAME'];
$username   = $_ENV['DB_USER'];
$password   = $_ENV['DB_PASS'];

//conexion a la base de datos
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión..." .$e->getMessage();
}

?>