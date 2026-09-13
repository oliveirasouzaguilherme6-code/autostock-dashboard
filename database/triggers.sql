USE projeto3bimestre2026;
-- TRIGGERS: execute este arquivo completo como script (Alt+X).
-- Mantemos a regra da rubrica: BEFORE UPDATE padroniza valores positivos.
DROP TRIGGER IF EXISTS trg_valores_positivos;
DROP TRIGGER IF EXISTS trg_inserir_valores_positivos;
DROP TRIGGER IF EXISTS trg_auditar_estoque;

CREATE TABLE IF NOT EXISTS historico_estoque (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    estoque_anterior INT NOT NULL,
    estoque_novo INT NOT NULL,
    alterado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historico_produto FOREIGN KEY (produto_id) REFERENCES produto(id)
) ENGINE=InnoDB;

DELIMITER $$
CREATE TRIGGER trg_valores_positivos BEFORE UPDATE ON produto
FOR EACH ROW
BEGIN
    SET NEW.preco = ABS(NEW.preco);
    SET NEW.estoque = ABS(NEW.estoque);
END$$

CREATE TRIGGER trg_inserir_valores_positivos BEFORE INSERT ON produto
FOR EACH ROW
BEGIN
    SET NEW.preco = ABS(NEW.preco);
    SET NEW.estoque = ABS(NEW.estoque);
END$$

-- AFTER: registra a mudança após a atualização.
-- OLD é o valor anterior; NEW é o valor que acabou de ser salvo.
CREATE TRIGGER trg_auditar_estoque AFTER UPDATE ON produto
FOR EACH ROW
BEGIN
    IF OLD.estoque <> NEW.estoque THEN
        INSERT INTO historico_estoque (produto_id, estoque_anterior, estoque_novo)
        VALUES (NEW.id, OLD.estoque, NEW.estoque);
    END IF;
END$$
DELIMITER ;

-- CONFERÊNCIA sem modificar estoque.
SHOW TRIGGERS;
SELECT * FROM historico_estoque ORDER BY id DESC LIMIT 10;
