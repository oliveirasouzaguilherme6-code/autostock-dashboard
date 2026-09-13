<?php
require_once __DIR__ . '/../../includes/autenticacao.php';
exigirLogin();
require_once __DIR__ . '/../../includes/funcoes.php';
require_once __DIR__ . '/../../includes/conexao.php';
require __DIR__ . '/../../includes/upload.php';
validarPost();
$modoEdicao = $modoEdicao ?? false;
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
$descricao = is_string($_POST['descricao'] ?? null) ? trim($_POST['descricao']) : '';
$subcategoria = filter_input(INPUT_POST, 'subcategoria_id', FILTER_VALIDATE_INT);
$preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
$estoque = filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT);
$imagem = null;
$_SESSION['form_produto'] = ['nome' => $nome, 'descricao' => $descricao, 'subcategoria_id' => $subcategoria, 'preco' => $preco, 'estoque' => $estoque];
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    if (($modoEdicao && (!$id || $id < 1)) || $nome === '' || mb_strlen($nome) > 150 || mb_strlen($descricao) > 3000 || !$subcategoria) {
        throw new InvalidArgumentException('Preencha o nome e selecione uma subcategoria válida. Confira também o tamanho dos textos.');
    }
    if ($preco === false || $preco === null || !is_finite($preco) || $preco < 0.01 || $preco > 99999999.99 || $estoque === false || $estoque === null || $estoque < 0 || $estoque > 1000000) {
        throw new InvalidArgumentException('Informe um preço positivo e um estoque inteiro entre 0 e 1.000.000.');
    }
    $preco = round($preco, 2);
    $pdo->beginTransaction();
    $consulta = $pdo->prepare('SELECT s.id FROM subcategoria s INNER JOIN categoria c ON c.id = s.categoria_id WHERE s.id = ? AND s.ativo = 1 AND c.ativo = 1 FOR UPDATE');
    $consulta->execute([$subcategoria]);
    if (!$consulta->fetch()) throw new InvalidArgumentException('A subcategoria selecionada não está disponível.');
    if ($modoEdicao) {
        $consulta = $pdo->prepare('SELECT id FROM produto WHERE id = ? AND ativo = 1 FOR UPDATE');
        $consulta->execute([$id]);
        if (!$consulta->fetch()) throw new InvalidArgumentException('A peça não está disponível para edição.');
    }
    $imagem = salvarImagem();
    if ($modoEdicao) {
        // COALESCE conserva a imagem atual quando nenhuma nova foto foi enviada.
        $pdo->prepare('UPDATE produto SET subcategoria_id = ?, nome = ?, preco = ?, estoque = ?, descricao = ?, imagem = COALESCE(?, imagem) WHERE id = ? AND ativo = 1')
            ->execute([$subcategoria, $nome, $preco, $estoque, $descricao, $imagem, $id]);
    } else {
        $pdo->prepare('INSERT INTO produto (subcategoria_id, nome, preco, estoque, descricao, imagem) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$subcategoria, $nome, $preco, $estoque, $descricao, $imagem]);
    }
    $pdo->commit();
    unset($_SESSION['form_produto']);
    mensagem($modoEdicao ? 'Peça atualizada com sucesso.' : 'Peça cadastrada com sucesso.');
    redirecionar('/admin/listar/');
} catch (InvalidArgumentException $erro) {
    mensagem($erro->getMessage(), 'warning');
} catch (PDOException $erro) {
    error_log('Gravação de produto: ' . $erro->getMessage());
    mensagem('Não foi possível salvar a peça. Confira os dados e tente novamente.', 'danger');
} catch (Throwable $erro) {
    error_log('Produto: ' . $erro->getMessage());
    mensagem('Não foi possível salvar a peça ou a imagem. Tente novamente.', 'danger');
}
if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
// Apenas a imagem criada nesta tentativa é removida se a gravação falhou.
if ($imagem) unlink(__DIR__ . '/../../' . $imagem);
redirecionar($modoEdicao ? '/admin/editar/?id=' . (int) $id : '/admin/cadastrar/');
