<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");

require_once 'config.php';

function responder(int $status, array $dados): void
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

// Salva a foto enviada pelo formulário
function salvarImagem(): ?string
{
    if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK || $_FILES['imagem']['size'] > 2097152) {
        throw new RuntimeException('A foto deve ter no máximo 2 MB.');
    }

    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $tipo = mime_content_type($_FILES['imagem']['tmp_name']);

    if (!isset($tipos[$tipo])) {
        throw new RuntimeException('Use uma foto JPG, PNG ou WEBP.');
    }

    $pasta = __DIR__ . '/uploads';
    if (!is_dir($pasta)) mkdir($pasta, 0775, true);

    $nome = uniqid('peca_', true) . '.' . $tipos[$tipo];
    if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta . '/' . $nome)) {
        throw new RuntimeException('Não foi possível salvar a foto.');
    }

    return 'uploads/' . $nome;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Números usados no dashboard
        if (($_GET['recurso'] ?? '') === 'resumo') {
            $sql = "SELECT
                        COUNT(*) AS total_produtos,
                        COALESCE(SUM(estoque), 0) AS total_unidades,
                        COALESCE(SUM(valor_estoque), 0) AS valor_estoque,
                        SUM(CASE WHEN estoque <= 10 THEN 1 ELSE 0 END) AS estoque_baixo
                    FROM vw_produtos_estoque";

            $resumo = $pdo->query($sql)->fetch();
            $resumo['unidades_vendidas'] = (int) $pdo
                ->query("SELECT COALESCE(SUM(quantidade), 0) FROM venda")
                ->fetchColumn();

            responder(200, $resumo);
        }

        // Lista de produtos
        $sql = "SELECT id AS produto_id, subcategoria_id, produto, preco, estoque,
                       descricao, imagem, subcategoria, categoria, valor_estoque
                FROM vw_produtos_estoque
                ORDER BY produto";

        responder(200, $pdo->query($sql)->fetchAll());
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(405, ['error' => 'Método não permitido.']);
    }

    $acao = $_POST['acao'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    // Exclusão lógica para preservar o registro
    if ($acao === 'excluir') {
        if (!$id) responder(400, ['error' => 'Peça inválida.']);

        $stmt = $pdo->prepare("UPDATE produto SET ativo = 0 WHERE id = ?");
        $stmt->execute([$id]);
        responder(200, ['message' => 'Peça excluída com sucesso.']);
    }

    // Registra a venda de uma unidade
    if ($acao === 'vender') {
        if (!$id) responder(400, ['error' => 'Peça inválida.']);

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("SELECT preco, estoque FROM produto WHERE id = ? AND ativo = 1 FOR UPDATE");
        $stmt->execute([$id]);
        $produto = $stmt->fetch();

        if (!$produto || (int) $produto['estoque'] <= 0) {
            $pdo->rollBack();
            responder(400, ['error' => 'Esta peça está sem estoque.']);
        }

        $pdo->prepare("UPDATE produto SET estoque = estoque - 1 WHERE id = ?")->execute([$id]);
        $pdo->prepare("INSERT INTO venda (produto_id, quantidade, valor_unitario) VALUES (?, 1, ?)")
            ->execute([$id, $produto['preco']]);
        $pdo->commit();
        responder(200, ['message' => 'Venda registrada com sucesso.']);
    }

    $nome = trim($_POST['nome'] ?? '');
    $subcategoriaId = filter_var($_POST['subcategoria_id'] ?? null, FILTER_VALIDATE_INT);
    $preco = filter_var($_POST['preco'] ?? null, FILTER_VALIDATE_FLOAT);
    $estoque = filter_var($_POST['estoque'] ?? null, FILTER_VALIDATE_INT);
    $descricao = trim($_POST['descricao'] ?? '');

    if ($nome === '' || !$subcategoriaId || $preco === false || $estoque === false) {
        responder(400, ['error' => 'Preencha todos os campos obrigatórios.']);
    }

    $imagem = salvarImagem();

    if ($acao === 'cadastrar') {
        $sql = "INSERT INTO produto
                    (subcategoria_id, nome, preco, estoque, descricao, imagem, ativo)
                VALUES (?, ?, ?, ?, ?, ?, 1)";

        $pdo->prepare($sql)->execute([
            $subcategoriaId, $nome, abs($preco), abs($estoque), $descricao, $imagem
        ]);
        responder(201, ['message' => 'Peça cadastrada com sucesso.']);
    }

    if ($acao === 'editar') {
        if (!$id) responder(400, ['error' => 'Peça inválida.']);

        if ($imagem) {
            $sql = "UPDATE produto SET subcategoria_id = ?, nome = ?, preco = ?, estoque = ?,
                    descricao = ?, imagem = ? WHERE id = ?";
            $valores = [$subcategoriaId, $nome, $preco, $estoque, $descricao, $imagem, $id];
        } else {
            $sql = "UPDATE produto SET subcategoria_id = ?, nome = ?, preco = ?, estoque = ?,
                    descricao = ? WHERE id = ?";
            $valores = [$subcategoriaId, $nome, $preco, $estoque, $descricao, $id];
        }

        $pdo->prepare($sql)->execute($valores);
        responder(200, ['message' => 'Peça atualizada com sucesso.']);
    }

    responder(400, ['error' => 'Ação inválida.']);
} catch (RuntimeException $e) {
    responder(400, ['error' => $e->getMessage()]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    responder(500, ['error' => 'Erro ao acessar o banco de dados.']);
}
