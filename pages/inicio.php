<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/conexao.php';
require_once __DIR__ . '/../includes/catalogo.php';

$produtos = [];
$erroPagina = '';
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    $resultado = listarProdutos($pdo, '', 0, 1, 12);
    $produtos = $resultado['produtos'];
} catch (Throwable $erro) {
    error_log('Início: ' . $erro->getMessage());
    $erroPagina = 'Não foi possível carregar as peças agora.';
}

$paginaAtualPublica = 'inicio';
$tituloPagina = 'Início | Genilson - Parts';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo">
    <section class="container pt-4">
        <img class="banner-inicio" src="<?= $raizProjeto ?>/assets/img/banner-genilson-parts.png" width="1912" height="823" alt="Genilson Parts: peças automotivas com qualidade">
    </section>
    <section class="apresentacao-inicio">
        <div class="container">
            <span class="rotulo-pagina">GENILSON - PARTS</span>
            <h1>Peças automotivas com atendimento direto</h1>
            <p>A Genilson - Parts é uma extensão da Genilson Pinturas. Consulte peças de lataria, estrutura e iluminação e confirme os detalhes pelo WhatsApp.</p>
            <div class="d-flex flex-wrap gap-2"><a class="btn btn-dark" href="<?= $raizProjeto ?>/pages/catalogo.php">Ver catálogo</a><a class="btn btn-outline-success" href="https://wa.me/5544997573991" target="_blank" rel="noopener noreferrer">Falar no WhatsApp</a></div>
        </div>
    </section>
    <section class="container pb-5">
        <div class="cabecalho-pagina"><div><span class="rotulo-pagina">PEÇAS</span><h2>Confira o catálogo</h2><p>Algumas peças disponíveis para consulta.</p></div><a href="<?= $raizProjeto ?>/pages/catalogo.php">Ver todas</a></div>
        <?php if ($erroPagina): ?><div class="alert alert-warning"><?= escapar($erroPagina) ?></div><?php else: require __DIR__ . '/../includes/grade-produtos.php'; endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
