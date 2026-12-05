CREATE DATABASE IF NOT EXISTS albergue
DEFAULT CHARACTER SET utf8mb4;

USE albergue;

CREATE TABLE usuario (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefone VARCHAR(20),
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'cliente') DEFAULT 'cliente'
);

CREATE TABLE quarto (
    idQuarto INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL UNIQUE,
    capacidade INT NOT NULL,
    banheiro ENUM('Sim', 'Nao') NOT NULL,
    descricao VARCHAR(255),
    valorDiaria DECIMAL(10,2) NOT NULL,
    status ENUM('Ativo', 'Inativo') DEFAULT 'Ativo'
);

CREATE TABLE cama (
    idCama INT AUTO_INCREMENT PRIMARY KEY,
    idQuarto INT NOT NULL,
    numero INT NOT NULL,
    tipo ENUM('Individual', 'Beliche superior', 'Beliche inferior') NOT NULL,
    caracteristicas VARCHAR(255),
    status ENUM('Ativa', 'Inativa') DEFAULT 'Ativa',

    UNIQUE (idQuarto, numero),
    FOREIGN KEY (idQuarto) REFERENCES quarto(idQuarto)
);

CREATE TABLE reserva (
    idReserva INT AUTO_INCREMENT PRIMARY KEY,
    idUsuario INT NOT NULL,
    dataInicio DATE NOT NULL,
    dataFim DATE NOT NULL,
    tipo ENUM('Cama', 'Quarto') NOT NULL,
    valorTotal DECIMAL(10,2) NOT NULL,
    dataReserva DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pendente', 'Confirmada', 'Cancelada') DEFAULT 'Pendente',
    pagamento ENUM('Pendente', 'Aprovado', 'Estornado') DEFAULT 'Pendente',

    FOREIGN KEY (idUsuario) REFERENCES usuario(idUsuario)
);

CREATE TABLE reserva_cama (
    idReserva INT NOT NULL,
    idCama INT NOT NULL,

    PRIMARY KEY (idReserva, idCama),
    FOREIGN KEY (idReserva) REFERENCES reserva(idReserva),
    FOREIGN KEY (idCama) REFERENCES cama(idCama)
);