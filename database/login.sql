USE projeto3bimestre2026;
-- LOGIN: execute este script depois de banco.sql no DBeaver.
-- A senha será gravada como hash pelo PHP, nunca como texto puro.
CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    tentativas INT NOT NULL DEFAULT 0,
    bloqueado_ate DATETIME NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- O administrador inicial é criado pelo terminal: php scripts/criar-admin.php
-- CONFERÊNCIA: não mostramos o hash da senha nesta consulta.
SELECT id, nome, email, ativo FROM usuario;
