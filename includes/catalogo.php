<?php
// A procedure retorna os produtos da página e, depois, o total encontrado.
function listarProdutos(PDO $pdo, string $busca, int $categoria, int $pagina, int $tamanho): array {
    $consulta = $pdo->prepare('CALL sp_listar_produtos(?, ?, ?, ?)');
    $consulta->execute([$busca, $categoria, $pagina, $tamanho]);
    $produtos = $consulta->fetchAll();
    $consulta->nextRowset();
    $total = (int) $consulta->fetchColumn();
    $consulta->closeCursor();
    return ['produtos' => $produtos, 'total' => $total];
}
// PDO pode retornar DECIMAL como texto. A API padroniza seus números.
function produtoJson(array $produto): array {
    return [
        'id' => (int) $produto['id'], 'categoria_id' => (int) $produto['categoria_id'],
        'subcategoria_id' => (int) $produto['subcategoria_id'],
        'produto' => $produto['produto'], 'categoria' => $produto['categoria'],
        'subcategoria' => $produto['subcategoria'], 'preco' => (float) $produto['preco'],
        'estoque' => (int) $produto['estoque'], 'valor_estoque' => (float) $produto['valor_estoque'],
        'descricao' => $produto['descricao'], 'imagem' => $produto['imagem'],
    ];
}
