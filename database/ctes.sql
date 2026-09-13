USE projeto3bimestre2026;
-- CTE: WITH cria um resultado temporário apenas para esta consulta.
-- Resumo do estoque por categoria.
WITH resumo_categoria AS (
    SELECT categoria, COUNT(*) AS produtos, SUM(estoque) AS unidades,
           SUM(valor_estoque) AS valor_total
    FROM vw_produtos_estoque
    GROUP BY categoria
)
SELECT categoria, produtos, unidades, valor_total
FROM resumo_categoria ORDER BY valor_total DESC;

-- CTE: separa as peças que precisam de atenção na reposição.
WITH estoque_baixo AS (
    SELECT produto, categoria, estoque
    FROM vw_produtos_estoque
    WHERE estoque <= 10
)
SELECT produto, categoria, estoque FROM estoque_baixo ORDER BY estoque, produto;
