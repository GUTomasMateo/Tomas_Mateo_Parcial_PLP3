// Controla la lógica del juego de trivia: temporizador, validación y puntaje.

let preguntas = [];
let indice = 0, puntaje = 0, tiempo = 15, intervalo;

// Cargar preguntas desde el servidor
fetch("includes/mt_cargar_preguntas.php")
    .then(res => res.json())
    .then(data => preguntas = data);

const btnComenzar = document.getElementById("btnComenzar");
const seccionInicio = document.getElementById("inicio");
const seccionJuego = document.getElementById("juego");
const seccionResultado = document.getElementById("resultado");

btnComenzar.addEventListener("click", iniciarJuego);

function iniciarJuego() {
    seccionInicio.classList.add("oculto");
    seccionJuego.classList.remove("oculto");
    indice = 0;
    puntaje = 0;
    mostrarPregunta();
}

function mostrarPregunta() {
    if (indice >= preguntas.length) return finalizarJuego();

    document.getElementById("pregunta").innerText = preguntas[indice].texto;
    const opcionesDiv = document.getElementById("opciones");
    opcionesDiv.innerHTML = "";

    preguntas[indice].opciones.forEach((op, i) => {
        const btn = document.createElement("button");
        btn.innerText = op;
        btn.onclick = () => validarRespuesta(i);
        opcionesDiv.appendChild(btn);
    });

    document.getElementById("feedback").innerText = "";
    iniciarTemporizador();
}

function validarRespuesta(indiceSeleccionado) {
    clearInterval(intervalo);
    const correcta = preguntas[indice].correcta;
    const feedback = document.getElementById("feedback");

    if (indiceSeleccionado === correcta) {
        puntaje += 10;
        feedback.innerText = "✅ Correcto!";
    } else {
        feedback.innerText = "❌ Incorrecto.";
    }

    document.getElementById("puntaje").innerText = puntaje;
    indice++;
    setTimeout(mostrarPregunta, 1000);
}

function iniciarTemporizador() {
    tiempo = 15;
    intervalo = setInterval(() => {
        document.getElementById("tiempo").innerText = tiempo--;
        if (tiempo < 0) {
            clearInterval(intervalo);
            validarRespuesta(-1);
        }
    }, 1000);
}

function finalizarJuego() {
    seccionJuego.classList.add("oculto");
    seccionResultado.classList.remove("oculto");
    document.getElementById("puntajeFinal").innerText = puntaje;
    document.getElementById("puntajeInput").value = puntaje;
}
