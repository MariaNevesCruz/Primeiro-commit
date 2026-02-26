CREATE DATABASE login;
USE login;
CREATE table usuarios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (100) NOT NULL,
    email VARCHAR (255) NOT NULL,
    sewnha VARCHAR (32) NOT NULL

)