<?php
require_once __DIR__ . '/funcoes.php';
$modoDashboard = $modoDashboard ?? false;
$tituloPagina = $tituloPagina ?? 'Genilson - Parts';
$cssExtra = $cssExtra ?? '';
$arquivoCssPrincipal = __DIR__ . '/../assets/css/style.css';
$versaoCssPrincipal = is_file($arquivoCssPrincipal) ? filemtime($arquivoCssPrincipal) : 1;
$buscaCabecalho = is_string($_GET['busca'] ?? null) ? mb_substr(trim($_GET['busca']), 0, 150) : '';
$arquivoAtual = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
$menuAtual = $modoDashboard ? '' : ($paginaAtualPublica ?? match ($arquivoAtual) {
    'catalogo.php', 'produtos.php', 'produto-detalhes.php' => 'catalogo',
    'sobre.php' => 'empresa',
    'contato.php' => 'contato',
    default => 'inicio',
});
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapar($tituloPagina) ?></title>
    <link href="<?= $raizProjeto ?>/assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $raizProjeto ?>/assets/css/style.css?v=<?= $versaoCssPrincipal ?>">
    <?php if ($cssExtra): $arquivoCssExtra = __DIR__ . '/..' . $cssExtra; ?><link rel="stylesheet" href="<?= $raizProjeto . escapar($cssExtra) ?>?v=<?= is_file($arquivoCssExtra) ? filemtime($arquivoCssExtra) : 1 ?>"><?php endif; ?>
</head>
<body class="<?= $modoDashboard ? 'pagina-admin' : '' ?>">
<a class="visually-hidden-focusable" href="#conteudo">Ir para o conteúdo</a>
<header class="cabecalho-site">
<?php if ($modoDashboard): ?>
    <div class="container topo-painel">
        <a class="logo-parts" href="<?= $raizProjeto ?>/dashboard/" aria-label="Genilson Parts - painel"><img src="<?= $raizProjeto ?>/assets/img/logo-header-preto.png" alt="Genilson Parts"></a>
        <div class="identificacao-painel"><strong>Painel administrativo</strong><span>Produtos e controle de estoque</span></div>
        <div class="usuario-painel"><span><?= escapar($_SESSION['usuario_nome'] ?? 'Administrador') ?></span><form action="<?= $raizProjeto ?>/login/sair.php" method="post"><?= campoToken() ?><button class="btn btn-sm btn-outline-light">Sair</button></form></div>
    </div>
    <nav class="menu-principal" aria-label="Menu administrativo"><div class="container links-menu links-menu-admin"><span>Área administrativa</span><a class="<?= ($paginaAtual ?? '') === 'painel' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/dashboard/">Resumo</a><a class="<?= ($paginaAtual ?? '') === 'produtos' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/admin/listar/">Produtos</a><a class="<?= ($paginaAtual ?? '') === 'categorias' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/admin/categorias/">Categorias</a><a class="<?= ($paginaAtual ?? '') === 'subcategorias' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/admin/subcategorias/">Subcategorias</a></div></nav>
<?php else: ?>
    <div class="container topo-loja">
        <a class="logo-parts" href="<?= $raizProjeto ?>/" aria-label="Genilson - Parts — início"><img src="<?= $raizProjeto ?>/assets/img/logo-header-preto.png" alt="Genilson Parts"></a>
        <form class="pesquisa-header" action="<?= $raizProjeto ?>/pages/catalogo.php" method="get" role="search">
            <label for="busca-header" class="visually-hidden">Buscar peça</label>
            <div class="input-group"><input id="busca-header" class="form-control" name="busca" maxlength="150" value="<?= escapar($buscaCabecalho) ?>" placeholder="Buscar capô, farol, para-choque..."><button class="btn btn-light border-start">Buscar</button></div>
        </form>
        <a class="btn btn-success contato-header" href="https://wa.me/5544997573991" target="_blank" rel="noopener noreferrer">WhatsApp</a>
    </div>
    <nav class="menu-principal" aria-label="Menu principal"><div class="container links-menu"><a class="<?= $menuAtual === 'inicio' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/">Início</a><a class="<?= $menuAtual === 'catalogo' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/pages/catalogo.php">Catálogo</a><a class="<?= $menuAtual === 'empresa' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/pages/sobre.php">Empresa</a><a class="<?= $menuAtual === 'contato' ? 'ativo' : '' ?>" href="<?= $raizProjeto ?>/pages/contato.php">Contato</a></div></nav>
<?php endif; ?>
</header>
<?php if (isset($_SESSION['mensagem'])): ?><div class="container mt-3"><div class="alert alert-<?= escapar($_SESSION['mensagem']['tipo']) ?>" role="status"><?= escapar($_SESSION['mensagem']['texto']) ?></div></div><?php unset($_SESSION['mensagem']); endif; ?>
