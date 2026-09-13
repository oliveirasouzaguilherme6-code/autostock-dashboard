<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/catalogo.php';

$busca = is_string($_GET['busca'] ?? null) ? mb_substr(trim($_GET['busca']), 0, 150) : '';
$pagina = max(1, min(100000, (int) filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT)));
$produtos = [];
$total = 0;
$erroPagina = '';

try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    $resultado = listarProdutos($pdo, $busca, 0, $pagina, 12);
    $total = $resultado['total'];
    $ultimaPagina = max(1, (int) ceil($total / 12));
    // Uma página antiga pode deixar de existir depois de remover uma peça.
    if ($pagina > $ultimaPagina) {
        redirecionar('/pages/catalogo.php?' . http_build_query(['busca' => $busca, 'pagina' => $ultimaPagina]));
    }
    $produtos = $resultado['produtos'];
} catch (Throwable $erro) {
    error_log('Catálogo: ' . $erro->getMessage());
    $erroPagina = 'Não foi possível carregar as peças. Tente novamente em instantes.';
}

$paginaAtualPublica = 'catalogo';
$tituloPagina = 'Catálogo | Genilson - Parts';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo" class="container py-5 catalogo">
    <div class="cabecalho-pagina">
        <div><span class="rotulo-pagina">CATÁLOGO</span><h1>Peças disponíveis</h1><p>Consulte as peças cadastradas e fale com a loja pelo WhatsApp.</p></div>
        <?php if ($busca !== ''): ?><a class="btn btn-outline-dark btn-sm" href="<?= $raizProjeto ?>/pages/catalogo.php">Limpar busca</a><?php endif; ?>
    </div>
    <?php if ($busca !== ''): ?><p class="resultado-busca">Resultado da busca por: <strong><?= escapar($busca) ?></strong></p><?php endif; ?>
    <?php if ($erroPagina): ?><div class="alert alert-warning" role="alert"><?= escapar($erroPagina) ?></div><?php else: require __DIR__ . '/../includes/grade-produtos.php'; endif; ?>
    <?php $paginas = (int) ceil($total / 12); if ($paginas > 1): ?>
    <nav class="d-flex gap-3 align-items-center mt-4" aria-label="Paginação do catálogo">
        <?php if ($pagina > 1): ?><a class="btn btn-outline-dark" href="?<?= escapar(http_build_query(['busca' => $busca, 'pagina' => $pagina - 1])) ?>">Anterior</a><?php endif; ?>
        <span>Página <?= $pagina ?> de <?= $paginas ?></span>
        <?php if ($pagina < $paginas): ?><a class="btn btn-outline-dark" href="?<?= escapar(http_build_query(['busca' => $busca, 'pagina' => $pagina + 1])) ?>">Próxima</a><?php endif; ?>
    </nav><?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
