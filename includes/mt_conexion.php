<?php
$dsn = "mysql:host=localhost;dbname=mt_quizdb;charset=utf8";
$usuario = "root";
$clave = "";

try {
    $conn = new PDO($dsn, $usuario, $clave);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
