<?php
include("mt_conexion.php");

$sql = $conn->query("SELECT id, texto, opcion_a, opcion_b, opcion_c, correcta FROM mt_preguntas");
$preguntas = [];

foreach ($sql as $row) {
    $preguntas[] = [
        "texto" => $row["texto"],
        "opciones" => [$row["opcion_a"], $row["opcion_b"], $row["opcion_c"]],
        "correcta" => intval($row["correcta"])
    ];
}

echo json_encode($preguntas);
?>
