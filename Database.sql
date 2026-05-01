CREATE DATABASE biblioteca;

USE biblioteca;

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    anio INT NOT NULL,
    editorial VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL
);