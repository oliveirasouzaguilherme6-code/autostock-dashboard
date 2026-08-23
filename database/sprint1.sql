USE projeto3bimestre2026;

-- Campos e tabela usados nas novas telas
ALTER TABLE produto
ADD COLUMN IF NOT EXISTS imagem VARCHAR(255) NULL AFTER descricao;

CREATE TABLE IF NOT EXISTS venda (
    id INT NOT NULL AUTO_INCREMENT,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    valor_unitario DECIMAL(10,2) NOT NULL,
    vendido_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_venda_produto
        FOREIGN KEY (produto_id) REFERENCES produto(id)
);

-- Dados usados no AutoStock
UPDATE categoria SET nome = 'Motor' WHERE id = 1;
UPDATE categoria SET nome = 'Freios' WHERE id = 2;
UPDATE subcategoria SET nome = 'Ignição' WHERE id = 1;
UPDATE subcategoria SET nome = 'Filtros' WHERE id = 2;
UPDATE subcategoria SET nome = 'Pastilhas' WHERE id = 3;

UPDATE produto
SET nome = 'Jogo de Velas de Ignição', preco = 189.90, estoque = 8, ativo = 1
WHERE id = 1;

UPDATE produto
SET nome = 'Filtro de Óleo', preco = 45.90, estoque = 32, ativo = 1
WHERE id = 2;

UPDATE produto
SET nome = 'Pastilha de Freio Dianteira', preco = 219.90, estoque = 15, ativo = 1
WHERE id = 3;

-- View analítica usada pela API
CREATE OR REPLACE VIEW vw_produtos_estoque AS
SELECT
    p.id,
    p.subcategoria_id,
    p.nome AS produto,
    p.preco,
    p.estoque,
    p.descricao,
    p.imagem,
    s.nome AS subcategoria,
    c.nome AS categoria,
    p.preco * p.estoque AS valor_estoque
FROM produto p
INNER JOIN subcategoria s ON p.subcategoria_id = s.id
INNER JOIN categoria c ON s.categoria_id = c.id
WHERE p.ativo = 1;

-- CTE com o resumo de cada categoria
WITH resumo AS (
    SELECT categoria, COUNT(*) AS produtos,
           SUM(estoque) AS unidades,
           SUM(valor_estoque) AS valor_total
    FROM vw_produtos_estoque
    GROUP BY categoria
)
SELECT * FROM resumo;

-- Trigger para evitar preço e estoque negativos
DROP TRIGGER IF EXISTS trg_valores_positivos;

CREATE TRIGGER trg_valores_positivos
BEFORE UPDATE ON produto
FOR EACH ROW
SET NEW.preco = ABS(NEW.preco), NEW.estoque = ABS(NEW.estoque);

-- Testes finais do banco
SELECT * FROM vw_produtos_estoque;
SELECT * FROM venda;
