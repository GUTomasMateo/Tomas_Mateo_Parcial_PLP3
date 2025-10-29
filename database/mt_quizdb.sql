CREATE DATABASE IF NOT EXISTS mt_quizdb;
USE mt_quizdb;

CREATE TABLE mt_preguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texto VARCHAR(255) NOT NULL,
    opcion_a VARCHAR(100),
    opcion_b VARCHAR(100),
    opcion_c VARCHAR(100),
    correcta TINYINT
);

CREATE TABLE mt_ranking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    puntaje INT,
    fecha DATETIME
);
