USE projeto3bimestre2026;
-- TESTES DE LEITURA. Execute após a instalação das rotinas.
SELECT * FROM vw_produtos_estoque ORDER BY produto;
SELECT fn_valor_estoque(50, 3) AS esperado_150;
CALL sp_listar_produtos('', 0, 1, 2);
CALL sp_listar_produtos('', 0, 2, 2);
CALL sp_listar_produtos('para', 0, 1, 12);

-- TESTE DE TRIGGER. Execute o bloco inteiro, de START TRANSACTION a ROLLBACK.
-- Requer pelo menos um produto. O ROLLBACK restaura preço, estoque e auditoria.
START TRANSACTION;
SET @produto_teste = (SELECT MIN(id) FROM produto WHERE ativo = 1);
UPDATE produto SET preco = -50, estoque = -3 WHERE id = @produto_teste;
SELECT id, preco, estoque FROM produto WHERE id = @produto_teste;
-- Esperado: preço 50, estoque 3. OLD/NEW aparecem no histórico se o saldo mudou.
SELECT * FROM historico_estoque WHERE produto_id = @produto_teste ORDER BY id DESC LIMIT 1;
ROLLBACK;

-- Confira a estrutura de relacionamentos no DBeaver (diagrama ER).
SHOW CREATE TABLE categoria;
SHOW CREATE TABLE subcategoria;
SHOW CREATE TABLE produto;
SHOW CREATE TABLE usuario;
SHOW CREATE TABLE historico_estoque;
