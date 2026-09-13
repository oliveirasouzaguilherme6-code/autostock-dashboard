<?php
require_once __DIR__ . '/../../includes/autenticacao.php';
exigirLogin();
require_once __DIR__ . '/../../includes/funcoes.php';
require_once __DIR__ . '/../../includes/conexao.php';
$produtos = [];
$erroPagina = '';
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    $produtos = $pdo->query('SELECT * FROM vw_produtos_estoque ORDER BY produto')->fetchAll();
} catch (Throwable $erro) {
    error_log('Lista de produtos: ' . $erro->getMessage());
    $erroPagina = 'Não foi possível carregar os produtos. Tente novamente em instantes.';
}
$tituloPagina = 'Gerenciar peças | Genilson - Parts';
$modoDashboard = true;
$paginaAtual = 'produtos';
require __DIR__ . '/../../includes/header.php';
?>
<main id="conteudo" class="container py-4">
    <div class="titulo-secao"><h1>Gerenciar peças</h1><a class="btn btn-laranja" href="<?= $raizProjeto ?>/admin/cadastrar/">Cadastrar peça</a></div>
    <?php if ($erroPagina): ?><div class="alert alert-warning"><?= escapar($erroPagina) ?></div><?php else: ?>
    <section class="card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Peça</th><th>Categoria / subcategoria</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr></thead><tbody>
        <?php if (!$produtos): ?><tr><td colspan="5">Nenhuma peça cadastrada.</td></tr><?php endif; ?>
        <?php foreach ($produtos as $produto): ?><tr>
            <td><?= escapar($produto['produto']) ?></td><td><?= escapar($produto['categoria'] . ' / ' . $produto['subcategoria']) ?></td><td class="text-nowrap"><?= dinheiro($produto['preco']) ?></td><td><?= (int) $produto['estoque'] ?></td>
            <td><div class="acoes-tabela"><a class="btn btn-sm btn-outline-dark" href="<?= $raizProjeto ?>/admin/editar/?id=<?= (int) $produto['id'] ?>">Editar</a><form action="<?= $raizProjeto ?>/admin/excluir/" method="post" data-confirmar="Remover esta peça do catálogo? O cadastro e o histórico de estoque serão preservados."><?= campoToken() ?><input type="hidden" name="id" value="<?= (int) $produto['id'] ?>"><button class="btn btn-sm btn-outline-danger">Excluir</button></form></div></td>
        </tr><?php endforeach; ?>
    </tbody></table></section><?php endif; ?>
</main>
<script src="<?= $raizProjeto ?>/dist/main.js" defer></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
