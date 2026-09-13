USE projeto3bimestre2026;
-- PROCEDURE: busca, filtro e paginação usados pela API e pela vitrine.
-- Execute o arquivo completo como script no DBeaver (Alt+X).
-- Categoria 0 significa todas. Página começa em 1. O limite máximo é 48.
DROP PROCEDURE IF EXISTS sp_listar_produtos;
DELIMITER $$
CREATE PROCEDURE sp_listar_produtos(
    IN busca VARCHAR(150), IN categoria_filtro INT,
    IN pagina INT, IN tamanho INT
)
BEGIN
    DECLARE deslocamento INT;
    SET pagina = LEAST(GREATEST(COALESCE(pagina, 1), 1), 100000);
    SET tamanho = LEAST(GREATEST(COALESCE(tamanho, 12), 1), 48);
    SET deslocamento = (pagina - 1) * tamanho;
    SELECT * FROM vw_produtos_estoque
    WHERE (COALESCE(busca, '') = '' OR produto LIKE CONCAT('%', busca, '%'))
      AND (COALESCE(categoria_filtro, 0) = 0 OR categoria_id = categoria_filtro)
    ORDER BY produto, id
    LIMIT tamanho OFFSET deslocamento;

    -- Segundo resultado: a interface calcula a quantidade de páginas.
    SELECT COUNT(*) AS total FROM vw_produtos_estoque
    WHERE (COALESCE(busca, '') = '' OR produto LIKE CONCAT('%', busca, '%'))
      AND (COALESCE(categoria_filtro, 0) = 0 OR categoria_id = categoria_filtro);
END$$
DELIMITER ;

-- TESTES de leitura: listagem geral e busca por para-choque.
CALL sp_listar_produtos('', 0, 1, 12);
CALL sp_listar_produtos('para', 0, 1, 6);
