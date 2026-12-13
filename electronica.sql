CREATE DATABASE electronica;
USE electronica;

CREATE TABLE usuario (
  noUsuario INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(30),
  apellidoP VARCHAR(30),
  apellidoM VARCHAR(30),
  correo VARCHAR(50),
  pais VARCHAR(30)
);
