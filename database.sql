
CREATE DATABASE IF NOT EXISTS sistema_resgate_animais;
USE sistema_resgate_animais;

CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255),
    tipo ENUM('admin', 'user') DEFAULT 'user'
);


CREATE TABLE animal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    especie ENUM('cachorro', 'gato', 'outro'),
    idade INT,
    sexo ENUM('macho', 'femea', 'desconhecido'),
    descricao TEXT,
    adotado ENUM('sim', 'nao') DEFAULT 'nao',
    foto VARCHAR(255)
);