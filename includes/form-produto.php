<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';
$id = $modoEdicao ? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) : null;
$produto = ['nome' => '', 'subcategoria_id' => '', 'preco' => '', 'estoque' => '', 'descricao' => '', 'imagem' => null];
$subcategorias = [];
$erroPagina = '';
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    if ($modoEdicao) {
        $consulta = $pdo->prepare('SELECT * FROM produto WHERE id = ? AND ativo = 1');
        $consulta->execute([$id ?: 0]);
        $encontrado = $consulta->fetch();
        if (!$encontrado) { http_response_code(404); throw new InvalidArgumentException('Peça não encontrada.'); }
        $produto = $encontrado;
    }
    $subcategorias = $pdo->query('SELECT s.id, s.nome, c.nome AS categoria FROM subcategoria s INNER JOIN categoria c ON c.id = s.categoria_id WHERE s.ativo = 1 AND c.ativo = 1 ORDER BY c.nome, s.nome')->fetchAll();
} catch (InvalidArgumentException $erro) {
    $erroPagina = $erro->getMessage();
} catch (Throwable $erro) {
    error_log('Formulário: ' . $erro->getMessage());
    $erroPagina = 'Não foi possível carregar o formulário. Verifique a conexão e tente novamente.';
}
if (isset($_SESSION['form_produto'])) {
    $produto = array_merge($produto, $_SESSION['form_produto']);
    unset($_SESSION['form_produto']);
}
$tituloPagina = ($modoEdicao ? 'Editar' : 'Cadastrar') . ' peça | Genilson - Parts';
$modoDashboard = true;
$paginaAtual = 'produtos';
require __DIR__ . '/header.php';
?>
<main id="conteudo" class="container py-4">
    <h1 class="h3 mb-4"><?= $modoEdicao ? 'Editar peça' : 'Cadastrar peça' ?></h1>
    <?php if ($erroPagina): ?><div class="alert alert-warning"><?= escapar($erroPagina) ?></div>
    <?php elseif (!$subcategorias): ?><div class="alert alert-info">Cadastre uma categoria e uma subcategoria antes de cadastrar peças.</div><a href="<?= $raizProjeto ?>/admin/categorias/">Cadastrar categoria</a>
    <?php else: ?>
    <form class="card p-4" action="<?= $raizProjeto ?>/admin/<?= $modoEdicao ? 'atualizar' : 'salvar' ?>/" method="post" enctype="multipart/form-data">
        <?= campoToken() ?><?php if ($modoEdicao): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="nome">Nome da peça</label><input class="form-control" id="nome" name="nome" maxlength="150" placeholder="Ex.: Capô — modelo e ano do carro" value="<?= escapar($produto['nome']) ?>" required></div>
            <div class="col-md-4"><label class="form-label" for="subcategoria">Subcategoria</label><select class="form-select" id="subcategoria" name="subcategoria_id" required><option value="">Selecione</option><?php foreach ($subcategorias as $sub): ?><option value="<?= (int) $sub['id'] ?>" <?= (int) $produto['subcategoria_id'] === (int) $sub['id'] ? 'selected' : '' ?>><?= escapar($sub['categoria'] . ' / ' . $sub['nome']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label" for="preco">Preço (R$)</label><input class="form-control" id="preco" name="preco" type="number" min="0.01" max="99999999.99" step="0.01" value="<?= escapar($produto['preco']) ?>" required></div>
            <div class="col-md-3"><label class="form-label" for="estoque">Estoque</label><input class="form-control" id="estoque" name="estoque" type="number" min="0" max="1000000" value="<?= escapar($produto['estoque']) ?>" required></div>
            <div class="col-md-6"><label class="form-label" for="imagem"><?= $modoEdicao ? 'Nova foto (opcional)' : 'Foto (opcional)' ?></label><input class="form-control" id="imagem" name="imagem" type="file" accept="image/jpeg,image/png,image/webp"><small class="text-secondary">JPG, PNG ou WEBP de até 2 MB. Ao editar, deixe vazio para manter a foto.</small></div>
            <div class="col-12"><label class="form-label" for="descricao">Descrição e aplicação</label><textarea class="form-control" id="descricao" name="descricao" maxlength="3000" rows="3" placeholder="Informe o modelo, ano, lado da peça e estado de conservação."><?= escapar($produto['descricao']) ?></textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-laranja"><?= $modoEdicao ? 'Salvar alterações' : 'Cadastrar peça' ?></button><a class="btn btn-outline-secondary" href="<?= $raizProjeto ?>/admin/listar/">Cancelar</a></div>
    </form><?php endif; ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
