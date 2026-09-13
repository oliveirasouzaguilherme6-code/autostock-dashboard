USE projeto3bimestre2026;
-- VIEW: centraliza as informações que a vitrine e a API precisam.
-- Execute depois de functions.sql.
CREATE OR REPLACE VIEW vw_produtos_estoque AS
SELECT p.id, p.subcategoria_id, s.categoria_id,
       p.nome AS produto, p.preco, p.estoque, p.descricao, p.imagem,
       s.nome AS subcategoria, c.nome AS categoria,
       fn_valor_estoque(p.preco, p.estoque) AS valor_estoque
FROM produto p
INNER JOIN subcategoria s ON s.id = p.subcategoria_id
INNER JOIN categoria c ON c.id = s.categoria_id
WHERE p.ativo = 1 AND s.ativo = 1 AND c.ativo = 1;

-- TESTE: produtos inativos não aparecem nesta consulta.
SELECT * FROM vw_produtos_estoque ORDER BY produto;
