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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarPost();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
    $descricao = is_string($_POST['descricao'] ?? null) ? trim($_POST['descricao']) : '';
    $acao = $_POST['acao'] ?? '';
    try {
        if (!$pdo) throw new RuntimeException('Banco indisponível.');
        $pdo->beginTransaction();
        if ($acao === 'excluir' || $acao === 'editar') {
            if (!$id || $id < 1) throw new InvalidArgumentException('Selecione uma categoria válida.');
            $consulta = $pdo->prepare('SELECT id FROM categoria WHERE id = ? AND ativo = 1 FOR UPDATE');
            $consulta->execute([$id]);
            if (!$consulta->fetch()) throw new InvalidArgumentException('Esta categoria não foi encontrada.');
        }
        if ($acao === 'excluir') {
            $consulta = $pdo->prepare('SELECT COUNT(*) FROM subcategoria WHERE categoria_id = ? AND ativo = 1');
            $consulta->execute([$id]);
            if ((int) $consulta->fetchColumn() > 0) throw new InvalidArgumentException('Não é possível excluir: existem subcategorias ativas vinculadas. Edite ou remova os vínculos primeiro.');
            // Exclusão lógica preserva registros antigos e suas referências.
            $pdo->prepare('UPDATE categoria SET ativo = 0 WHERE id = ?')->execute([$id]);
        } elseif ($acao === 'cadastrar' || $acao === 'editar') {
            if ($nome === '' || mb_strlen($nome) > 100 || mb_strlen($descricao) > 3000) throw new InvalidArgumentException('Informe um nome de até 100 caracteres e uma descrição de até 3.000 caracteres.');
            if ($acao === 'editar') {
                $pdo->prepare('UPDATE categoria SET nome = ?, descricao = ? WHERE id = ?')->execute([$nome, $descricao, $id]);
            } else {
                $pdo->prepare('INSERT INTO categoria (nome, descricao) VALUES (?, ?)')->execute([$nome, $descricao]);
            }
        } else {
            throw new InvalidArgumentException('Ação inválida.');
        }
        $pdo->commit();
        mensagem($acao === 'excluir' ? 'Categoria excluída com sucesso.' : 'Categoria salva com sucesso.');
        redirecionar('/admin/categorias/');
    } catch (InvalidArgumentException $erro) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        $erroPagina = $erro->getMessage();
    } catch (PDOException $erro) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        error_log('categoria: ' . $erro->getMessage());
        $erroPagina = 'Não foi possível concluir a operação. Confira os vínculos e tente novamente.';
    } catch (Throwable $erro) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        error_log('categoria: ' . $erro->getMessage());
        $erroPagina = 'Não foi possível acessar os dados. Tente novamente.';
    }
    $idEdicao = $acao === 'editar' ? (int) $id : 0;
}
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    $registros = $pdo->query('SELECT * FROM categoria WHERE ativo = 1 ORDER BY nome')->fetchAll();
    if ($idEdicao && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $consulta = $pdo->prepare('SELECT * FROM categoria WHERE id = ? AND ativo = 1');
        $consulta->execute([$idEdicao]);
        $registro = $consulta->fetch();
        if (!$registro) {
            $idEdicao = 0;
            $erroPagina = 'Categoria não encontrada.';
        } else {
            $nome = $registro['nome'];
            $descricao = $registro['descricao'] ?? '';
        }
    }
} catch (Throwable $erro) {
    error_log('Listagem de categorias: ' . $erro->getMessage());
    $erroPagina = 'Não foi possível carregar as categorias. Tente novamente.';
}
$tituloPagina = 'Categorias | Genilson - Parts';
$modoDashboard = true;
$paginaAtual = 'categorias';
require __DIR__ . '/../../includes/header.php';
?>
<main id="conteudo" class="container py-4">
    <h1 class="h3 mb-4">Gerenciar categorias</h1>
    <?php if ($erroPagina): ?><div class="alert alert-warning" role="alert"><?= escapar($erroPagina) ?></div><?php endif; ?>
    <div class="row g-4"><div class="col-lg-4">
        <form method="post" class="card p-4">
            <h2 class="h5"><?= $idEdicao ? 'Editar categoria' : 'Cadastrar categoria' ?></h2>
            <?= campoToken() ?><input type="hidden" name="acao" value="<?= $idEdicao ? 'editar' : 'cadastrar' ?>"><input type="hidden" name="id" value="<?= $idEdicao ?>">
            <label class="form-label mt-3" for="nome">Nome</label><input class="form-control" id="nome" name="nome" maxlength="100" value="<?= escapar($nome) ?>" required>
            <label class="form-label mt-3" for="descricao">Descrição</label><textarea class="form-control" id="descricao" name="descricao" maxlength="3000" rows="3"><?= escapar($descricao) ?></textarea>
            <button class="btn btn-laranja mt-3"><?= $idEdicao ? 'Salvar alterações' : 'Cadastrar' ?></button>
            <?php if ($idEdicao): ?><a class="btn btn-outline-secondary mt-2" href="<?= $raizProjeto ?>/admin/categorias/">Cancelar edição</a><?php endif; ?>
        </form>
    </div><div class="col-lg-8"><section class="card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Nome</th><th>Descrição</th><th>Ações</th></tr></thead><tbody>
        <?php if (!$registros): ?><tr><td colspan="3">Nenhuma categoria cadastrada.</td></tr><?php endif; ?>
        <?php foreach ($registros as $registro): ?><tr><td><?= escapar($registro['nome']) ?></td><td><?= escapar($registro['descricao']) ?></td><td><div class="acoes-tabela">
            <a class="btn btn-sm btn-outline-dark" href="?editar=<?= (int) $registro['id'] ?>">Editar</a>
            <form method="post" data-confirmar="Excluir esta categoria? Vínculos ativos impedem a exclusão."><?= campoToken() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int) $registro['id'] ?>"><button class="btn btn-sm btn-outline-danger">Excluir</button></form>
        </div></td></tr><?php endforeach; ?>
    </tbody></table></section></div></div>
</main>
<script src="<?= $raizProjeto ?>/dist/main.js" defer></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
