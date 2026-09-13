<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/conexao.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produto = false;
$erroPagina = '';
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    $consulta = $pdo->prepare('SELECT * FROM vw_produtos_estoque WHERE id = ?');
    $consulta->execute([$id ?: 0]);
    $produto = $consulta->fetch();
    if (!$produto) { http_response_code(404); $erroPagina = 'Peça não encontrada.'; }
} catch (Throwable $erro) {
    error_log('Detalhes: ' . $erro->getMessage());
    http_response_code(503);
    $erroPagina = 'Não foi possível carregar esta peça. Tente novamente em instantes.';
}
$tituloPagina = ($produto ? $produto['produto'] : 'Peça não encontrada') . ' | Genilson - Parts';
$paginaAtualPublica = 'catalogo';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo" class="container py-4">
    <a href="<?= $raizProjeto ?>/pages/catalogo.php">← Voltar ao catálogo</a>
    <?php if ($erroPagina): ?><div class="alert alert-warning mt-4"><?= escapar($erroPagina) ?></div><?php else: $foto = imagemProduto($produto['imagem']); ?>
    <section class="card p-4 mt-4"><div class="row g-4 align-items-center">
        <div class="col-md-6"><?php if ($foto): ?><img class="foto-detalhe" src="<?= $raizProjeto ?>/<?= escapar($foto) ?>" alt="<?= escapar($produto['produto']) ?>"><?php else: ?><div class="foto-detalhe foto-vazia">Foto não cadastrada</div><?php endif; ?></div>
        <div class="col-md-6">
            <span class="small text-secondary"><?= escapar($produto['categoria']) ?> / <?= escapar($produto['subcategoria']) ?></span>
            <h1 class="h2 mt-3"><?= escapar($produto['produto']) ?></h1>
            <h2 class="h6 mt-4">Sobre esta peça</h2>
            <p class="text-secondary descricao-peca"><?= escapar($produto['descricao'] ?: 'Esta peça pertence à categoria ' . $produto['categoria'] . '. Fale com a loja para conhecer suas características e confirmar se ela serve no seu veículo.') ?></p>
            <p class="preco-produto"><?= dinheiro($produto['preco']) ?></p><p><?= (int) $produto['estoque'] ?> unidade(s) em estoque</p>
            <a class="btn btn-success" href="<?= escapar(linkWhatsApp($produto['produto'])) ?>" target="_blank" rel="noopener noreferrer">Consultar pelo WhatsApp</a>
            <p class="small text-secondary mt-3">Confirme a aplicação e a disponibilidade com a loja.</p>
        </div>
    </div></section><?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
