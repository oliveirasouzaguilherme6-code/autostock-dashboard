<?php
require_once __DIR__ . '/../../includes/autenticacao.php';
exigirLogin();
require_once __DIR__ . '/../../includes/funcoes.php';
require_once __DIR__ . '/../../includes/conexao.php';
$erroPagina = '';
$nome = '';
$descricao = '';
$idEdicao = max(0, (int) filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT));
$registros = [];
$categorias = [];
$categoriaId = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarPost();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
    $descricao = is_string($_POST['descricao'] ?? null) ? trim($_POST['descricao']) : '';
    $acao = $_POST['acao'] ?? '';
    $categoriaId = (int) filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
    try {
        if (!$pdo) throw new RuntimeException('Banco indisponível.');
        $pdo->beginTransaction();
        if ($acao === 'excluir' || $acao === 'editar') {
            if (!$id || $id < 1) throw new InvalidArgumentException('Selecione uma subcategoria válida.');
            $consulta = $pdo->prepare('SELECT id FROM subcategoria WHERE id = ? AND ativo = 1 FOR UPDATE');
            $consulta->execute([$id]);
            if (!$consulta->fetch()) throw new InvalidArgumentException('Esta subcategoria não foi encontrada.');
        }
        if ($acao === 'excluir') {
            $consulta = $pdo->prepare('SELECT COUNT(*) FROM produto WHERE subcategoria_id = ? AND ativo = 1');
            $consulta->execute([$id]);
            if ((int) $consulta->fetchColumn() > 0) throw new InvalidArgumentException('Não é possível excluir: existem produtos ativos vinculados. Edite ou remova os vínculos primeiro.');
            // Exclusão lógica preserva registros antigos e suas referências.
            $pdo->prepare('UPDATE subcategoria SET ativo = 0 WHERE id = ?')->execute([$id]);
        } elseif ($acao === 'cadastrar' || $acao === 'editar') {
            if ($nome === '' || mb_strlen($nome) > 100 || mb_strlen($descricao) > 3000) throw new InvalidArgumentException('Informe um nome de até 100 caracteres e uma descrição de até 3.000 caracteres.');
            $consulta = $pdo->prepare('SELECT id FROM categoria WHERE id = ? AND ativo = 1 FOR UPDATE');
            $consulta->execute([$categoriaId]);
            if (!$consulta->fetch()) throw new InvalidArgumentException('Selecione uma categoria ativa.');
            if ($acao === 'editar') {
                $pdo->prepare('UPDATE subcategoria SET categoria_id = ?, nome = ?, descricao = ? WHERE id = ?')->execute([$categoriaId, $nome, $descricao, $id]);
            } else {
                $pdo->prepare('INSERT INTO subcategoria (categoria_id, nome, descricao) VALUES (?, ?, ?)')->execute([$categoriaId, $nome, $descricao]);
            }
        } else {
            throw new InvalidArgumentException('Ação inválida.');
        }
        $pdo->commit();
        mensagem($acao === 'excluir' ? 'Subcategoria excluída com sucesso.' : 'Subcategoria salva com sucesso.');
        redirecionar('/admin/subcategorias/');
    } catch (InvalidArgumentException $erro) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        $erroPagina = $erro->getMessage();
    } catch (PDOException $erro) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        error_log('subcategoria: ' . $erro->getMessage());
        $erroPagina = 'Não foi possível concluir a operação. Confira os vínculos e tente novamente.';
    } catch (Throwable $erro) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        error_log('subcategoria: ' . $erro->getMessage());
        $erroPagina = 'Não foi possível acessar os dados. Tente novamente.';
    }
    $idEdicao = $acao === 'editar' ? (int) $id : 0;
}
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    $categorias = $pdo->query('SELECT id, nome FROM categoria WHERE ativo = 1 ORDER BY nome')->fetchAll();
    $registros = $pdo->query('SELECT s.*, c.nome AS categoria FROM subcategoria s INNER JOIN categoria c ON c.id = s.categoria_id WHERE s.ativo = 1 ORDER BY s.nome')->fetchAll();
    if ($idEdicao && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $consulta = $pdo->prepare('SELECT * FROM subcategoria WHERE id = ? AND ativo = 1');
        $consulta->execute([$idEdicao]);
        $registro = $consulta->fetch();
        if (!$registro) {
            $idEdicao = 0;
            $erroPagina = 'Subcategoria não encontrada.';
        } else {
            $nome = $registro['nome'];
            $descricao = $registro['descricao'] ?? '';
            $categoriaId = (int) $registro['categoria_id'];
        }
    }
} catch (Throwable $erro) {
    error_log('Listagem de subcategorias: ' . $erro->getMessage());
    $erroPagina = 'Não foi possível carregar as subcategorias. Tente novamente.';
}
$tituloPagina = 'Subcategorias | Genilson - Parts';
$modoDashboard = true;
$paginaAtual = 'subcategorias';
require __DIR__ . '/../../includes/header.php';
?>
<main id="conteudo" class="container py-4">
    <h1 class="h3 mb-4">Gerenciar subcategorias</h1>
    <?php if ($erroPagina): ?><div class="alert alert-warning" role="alert"><?= escapar($erroPagina) ?></div><?php endif; ?>
    <div class="row g-4"><div class="col-lg-4">
        <form method="post" class="card p-4">
            <h2 class="h5"><?= $idEdicao ? 'Editar subcategoria' : 'Cadastrar subcategoria' ?></h2>
            <?= campoToken() ?><input type="hidden" name="acao" value="<?= $idEdicao ? 'editar' : 'cadastrar' ?>"><input type="hidden" name="id" value="<?= $idEdicao ?>">
            <label class="form-label mt-3" for="nome">Nome</label><input class="form-control" id="nome" name="nome" maxlength="100" value="<?= escapar($nome) ?>" required>
            <label class="form-label mt-3" for="categoria">Categoria</label><select class="form-select" id="categoria" name="categoria_id" required><option value="">Selecione</option><?php foreach ($categorias as $categoria): ?><option value="<?= (int) $categoria['id'] ?>" <?= $categoriaId === (int) $categoria['id'] ? 'selected' : '' ?>><?= escapar($categoria['nome']) ?></option><?php endforeach; ?></select>
            <label class="form-label mt-3" for="descricao">Descrição</label><textarea class="form-control" id="descricao" name="descricao" maxlength="3000" rows="3"><?= escapar($descricao) ?></textarea>
            <button class="btn btn-laranja mt-3"><?= $idEdicao ? 'Salvar alterações' : 'Cadastrar' ?></button>
            <?php if ($idEdicao): ?><a class="btn btn-outline-secondary mt-2" href="<?= $raizProjeto ?>/admin/subcategorias/">Cancelar edição</a><?php endif; ?>
        </form>
    </div><div class="col-lg-8"><section class="card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Nome</th><th>Categoria</th><th>Descrição</th><th>Ações</th></tr></thead><tbody>
        <?php if (!$registros): ?><tr><td colspan="4">Nenhuma subcategoria cadastrada.</td></tr><?php endif; ?>
        <?php foreach ($registros as $registro): ?><tr><td><?= escapar($registro['nome']) ?></td><td><?= escapar($registro['categoria']) ?></td><td><?= escapar($registro['descricao']) ?></td><td><div class="acoes-tabela">
            <a class="btn btn-sm btn-outline-dark" href="?editar=<?= (int) $registro['id'] ?>">Editar</a>
            <form method="post" data-confirmar="Excluir esta subcategoria? Vínculos ativos impedem a exclusão."><?= campoToken() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int) $registro['id'] ?>"><button class="btn btn-sm btn-outline-danger">Excluir</button></form>
        </div></td></tr><?php endforeach; ?>
    </tbody></table></section></div></div>
</main>
<script src="<?= $raizProjeto ?>/dist/main.js" defer></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
