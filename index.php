<?php
include("includes/mt_conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - PLP3</title>
    <link rel="stylesheet" href="css/mt_estilos.css">
</head>
<body>

<header class="mt-header">
    <img src="mt_assets/imagenes/mt_logo.png" alt="Logo" class="mt-logo">
    <h1>QuizMaster</h1>
</header>

<main class="mt-main">
    <section id="inicio" class="mt-seccion">
        <h2>Bienvenido al desafío de conocimiento</h2>
        <p>Presiona el botón para comenzar el juego.</p>
        <button id="btnComenzar" class="mt-boton">Comenzar</button>
    </section>

    <section id="juego" class="mt-seccion oculto">
        <div id="pregunta" class="mt-pregunta"></div>
        <div id="opciones" class="mt-opciones"></div>
        <div class="mt-info">
            <p>Tiempo: <span id="tiempo">15</span>s</p>
            <p>Puntaje: <span id="puntaje">0</span></p>
        </div>
        <p id="feedback"></p>
    </section>

    <section id="resultado" class="mt-seccion oculto">
        <h2>Resultado Final</h2>
        <p>Tu puntaje: <span id="puntajeFinal"></span></p>
        <form id="formGuardar" method="POST" action="includes/mt_guardar_puntaje.php">
            <input type="text" name="nombre" placeholder="Tu nombre" required>
            <input type="hidden" name="puntaje" id="puntajeInput">
            <button type="submit" class="mt-boton">Guardar Puntaje</button>
        </form>
    </section>
</main>

<footer class="mt-footer">
    <p>2025 - Desarrollado por Tomas Mateo | PLP3 UCP</p>
</footer>

<script src="js/mt_script.js"></script>
</body>
</html>
