-- 1. CRIAÇÃO DO BANCO: execute este arquivo como script no DBeaver (Alt+X).
-- MariaDB 10.4+ ou MySQL 8.0+. Não apaga tabelas nem dados existentes.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS projeto3bimestre2026
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE projeto3bimestre2026;

-- 2. CRIAÇÃO DAS TABELAS: categoria 1:N subcategoria 1:N produto.
CREATE TABLE IF NOT EXISTS categoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subcategoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_subcategoria_categoria FOREIGN KEY (categoria_id) REFERENCES categoria(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subcategoria_id INT NOT NULL,
    nome VARCHAR(150) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0,
    descricao TEXT NULL,
    imagem VARCHAR(255) NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_produto_subcategoria FOREIGN KEY (subcategoria_id) REFERENCES subcategoria(id)
) ENGINE=InnoDB;

-- CONFERÊNCIA: cadastre as peças reais pelo painel depois da instalação.
SHOW TABLES;
