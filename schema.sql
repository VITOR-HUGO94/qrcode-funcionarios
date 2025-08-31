CREATE DATABASE qr_funcionarios;
USE qr_funcionarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    departamento VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

-- Usuário admin inicial (senha: admin123)
INSERT INTO usuarios (usuario, senha) 
VALUES ('admin', MD5('admin123'));