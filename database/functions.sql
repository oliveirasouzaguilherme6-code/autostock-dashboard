USE projeto3bimestre2026;
-- FUNCTION: reutiliza o cálculo financeiro nas views e consultas.
-- Execute o arquivo inteiro como script (Alt+X), incluindo DELIMITER.
DROP FUNCTION IF EXISTS fn_valor_estoque;
DELIMITER $$
CREATE FUNCTION fn_valor_estoque(preco DECIMAL(10,2), quantidade INT)
RETURNS DECIMAL(20,2)
DETERMINISTIC
NO SQL
BEGIN
    RETURN COALESCE(preco, 0) * COALESCE(quantidade, 0);
END$$
DELIMITER ;

-- TESTE: resultado esperado 150,00.
SELECT fn_valor_estoque(50.00, 3) AS valor_total;
