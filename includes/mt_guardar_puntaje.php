<?php
include("mt_conexion.php");

$nombre = $_POST["nombre"];
$puntaje = $_POST["puntaje"];

$stmt = $conn->prepare("INSERT INTO mt_ranking (nombre, puntaje, fecha) VALUES (?, ?, NOW())");
$stmt->execute([$nombre, $puntaje]);

echo "<h2>Puntaje guardado con éxito 🎉</h2>";
echo "<a href='../index.php'>Volver al inicio</a>";
?>
