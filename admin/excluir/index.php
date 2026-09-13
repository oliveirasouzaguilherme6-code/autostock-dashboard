<?php
require_once __DIR__ . '/../../includes/autenticacao.php';
exigirLogin();
require_once __DIR__ . '/../../includes/funcoes.php';
require_once __DIR__ . '/../../includes/conexao.php';
validarPost();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    if (!$id || $id < 1) throw new InvalidArgumentException('Selecione uma peça válida.');
    // Exclusão lógica: preserva o cadastro e o histórico de estoque.
    $consulta = $pdo->prepare('UPDATE produto SET ativo = 0 WHERE id = ? AND ativo = 1');
    $consulta->execute([$id]);
    mensagem($consulta->rowCount() ? 'Peça removida do catálogo. O histórico foi preservado.' : 'A peça já foi removida ou não foi encontrada.', 'info');
} catch (InvalidArgumentException $erro) {
    mensagem($erro->getMessage(), 'warning');
} catch (Throwable $erro) {
    error_log('Exclusão: ' . $erro->getMessage());
    mensagem('Não foi possível excluir a peça. Tente novamente.', 'danger');
}
redirecionar('/admin/listar/');
