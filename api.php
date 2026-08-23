<?php

// Define que a resposta da API será em JSON
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

// Importa a conexão com o banco de dados
require_once 'config.php';

try {
    // Busca os produtos usando a View criada no banco
    $sql = "SELECT
                id AS produto_id,
                produto,
                preco,
                estoque,
                subcategoria,
                categoria,
                valor_estoque
            FROM vw_produtos_estoque
            ORDER BY categoria, subcategoria, produto";

    // Prepara e executa a consulta
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    // Guarda os resultados encontrados
    $dados = $stmt->fetchAll();

    // Retorna os dados em formato JSON
    http_response_code(200);
    echo json_encode(
        $dados,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

} catch (PDOException $e) {
    // Retorna erro caso a consulta não funcione
    http_response_code(500);
    echo json_encode([
        "error" => "Erro ao buscar os produtos"
    ]);
}