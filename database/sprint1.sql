USE projeto3bimestre2026;

-- View para juntar os dados dos produtos
CREATE OR REPLACE VIEW vw_produtos_estoque AS
SELECT
    p.id,
    p.nome AS produto,
    p.preco,
    p.estoque,
    s.nome AS subcategoria,
    c.nome AS categoria,
    p.preco * p.estoque AS valor_estoque
FROM produto p
INNER JOIN subcategoria s
    ON p.subcategoria_id = s.id
INNER JOIN categoria c
    ON s.categoria_id = c.id
WHERE p.ativo = 1;

-- Teste da View
SELECT * FROM vw_produtos_estoque;


-- Resumo dos produtos por categoria usando CTE
WITH resumo AS (
    SELECT
        categoria,
        COUNT(*) AS total_produtos,
        SUM(estoque) AS total_estoque,
        SUM(valor_estoque) AS valor_total
    FROM vw_produtos_estoque
    GROUP BY categoria
)
SELECT * FROM resumo;


-- Trigger para não permitir preço e estoque negativos
DROP TRIGGER IF EXISTS trg_valores_positivos;

CREATE TRIGGER trg_valores_positivos
BEFORE UPDATE ON produto
FOR EACH ROW
SET
    NEW.preco = ABS(NEW.preco),
    NEW.estoque = ABS(NEW.estoque);


-- Teste do Trigger
UPDATE produto
SET preco = -250, estoque = -35
WHERE id = 2;

SELECT id, nome, preco, estoque
FROM produto
WHERE id = 2;