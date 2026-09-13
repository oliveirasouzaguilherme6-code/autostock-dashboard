<?php
require_once __DIR__ . '/../includes/autenticacao.php';
exigirLogin();
require_once __DIR__ . '/../includes/funcoes.php';
$nomeUsuario = is_string($_SESSION['usuario_nome'] ?? null) ? $_SESSION['usuario_nome'] : 'Administrador';
$erroConta = '';
$dadosConta = ['nome' => $nomeUsuario, 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'atualizar_conta') {
    validarPost();
    $nomeConta = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
    $emailConta = is_string($_POST['email'] ?? null) ? strtolower(trim($_POST['email'])) : '';
    $senhaAtual = is_string($_POST['senha_atual'] ?? null) ? $_POST['senha_atual'] : '';
    $novaSenha = is_string($_POST['nova_senha'] ?? null) ? $_POST['nova_senha'] : '';
    $confirmarSenha = is_string($_POST['confirmar_senha'] ?? null) ? $_POST['confirmar_senha'] : '';
    $dadosConta = ['nome' => $nomeConta, 'email' => $emailConta];
    try {
        if (!$pdo) throw new RuntimeException('Banco indisponível.');
        if ($nomeConta === '' || mb_strlen($nomeConta) > 100 || !filter_var($emailConta, FILTER_VALIDATE_EMAIL) || strlen($emailConta) > 150) {
            throw new InvalidArgumentException('Informe um nome e um e-mail válidos.');
        }
        if ($senhaAtual === '') throw new InvalidArgumentException('Digite sua senha atual para confirmar.');
        if ($novaSenha !== '' && (strlen($novaSenha) < 8 || strlen($novaSenha) > 72)) {
            throw new InvalidArgumentException('A nova senha deve ter entre 8 e 72 caracteres.');
        }
        if ($novaSenha !== $confirmarSenha) throw new InvalidArgumentException('A confirmação da nova senha está diferente.');

        $consulta = $pdo->prepare('SELECT senha FROM usuario WHERE id = ? AND ativo = 1');
        $consulta->execute([$_SESSION['usuario_id']]);
        $usuarioConta = $consulta->fetch();
        if (!$usuarioConta || !password_verify($senhaAtual, $usuarioConta['senha'])) {
            throw new InvalidArgumentException('A senha atual está incorreta.');
        }
        $consulta = $pdo->prepare('SELECT id FROM usuario WHERE email = ? AND id <> ?');
        $consulta->execute([$emailConta, $_SESSION['usuario_id']]);
        if ($consulta->fetch()) throw new InvalidArgumentException('Este e-mail já está em uso.');

        $hashSenha = $novaSenha !== '' ? password_hash($novaSenha, PASSWORD_DEFAULT) : $usuarioConta['senha'];
        $consulta = $pdo->prepare('UPDATE usuario SET nome = ?, email = ?, senha = ? WHERE id = ?');
        $consulta->execute([$nomeConta, $emailConta, $hashSenha, $_SESSION['usuario_id']]);
        $_SESSION['usuario_nome'] = $nomeConta;
        mensagem('Dados da conta atualizados com sucesso.');
        redirecionar('/dashboard/');
    } catch (InvalidArgumentException $erro) {
        $erroConta = $erro->getMessage();
    } catch (Throwable $erro) {
        error_log('Atualização da conta: ' . $erro->getMessage());
        $erroConta = 'Não foi possível atualizar a conta. Tente novamente.';
    }
}

try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    if ($dadosConta['email'] === '') {
        $consulta = $pdo->prepare('SELECT nome, email FROM usuario WHERE id = ? AND ativo = 1');
        $consulta->execute([$_SESSION['usuario_id']]);
        $registroConta = $consulta->fetch();
        if ($registroConta) $dadosConta = $registroConta;
    }
} catch (Throwable $erro) {
    error_log('Leitura da conta: ' . $erro->getMessage());
    $erroConta = 'Não foi possível carregar os dados da conta.';
}
$tituloPagina = 'Painel administrativo | Genilson - Parts';
$modoDashboard = true;
$paginaAtual = 'painel';
$cssExtra = '/assets/css/dashboard.css';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo" class="container painel-conteudo">
    <div id="painel-dados" data-api="<?= $raizProjeto ?>/api/listar.php">
        <div class="painel-titulo">
            <div><span class="painel-rotulo">VISÃO GERAL</span><h1>Resumo do catálogo</h1><p>Olá, <?= escapar($nomeUsuario) ?>. Acompanhe os produtos e o estoque.</p></div>
            <div class="d-flex gap-2"><a class="btn btn-laranja" href="<?= $raizProjeto ?>/admin/cadastrar/">Cadastrar peça</a><button id="atualizar-dashboard" class="btn btn-outline-secondary">Atualizar</button></div>
        </div>
        <div id="mensagem-dashboard" class="small mb-3" role="status">Carregando...</div>
        <section class="row g-3 mb-4" aria-label="Resumo do estoque">
            <div class="col-6 col-lg-3"><div class="resumo-card"><span>Produtos</span><strong id="total-produtos">—</strong></div></div>
            <div class="col-6 col-lg-3"><div class="resumo-card"><span>Unidades</span><strong id="total-unidades">—</strong></div></div>
            <div class="col-6 col-lg-3"><div class="resumo-card"><span>Valor em estoque</span><strong id="valor-estoque">—</strong></div></div>
            <div class="col-6 col-lg-3"><div class="resumo-card alerta"><span>Estoque baixo</span><strong id="estoque-baixo">—</strong></div></div>
        </section>
        <section class="painel-caixa">
            <div class="painel-filtros">
                <div><h2>Produtos</h2><p id="destaque-categoria"></p></div>
                <div><label for="filtro-categoria">Categoria</label><select id="filtro-categoria" class="form-select form-select-sm" disabled><option value="0">Todas</option></select></div>
                <div class="form-check"><input id="filtro-estoque" type="checkbox" class="form-check-input"><label for="filtro-estoque" class="form-check-label">Somente estoque baixo</label></div>
            </div>
            <span id="mensagem-filtros" class="small text-danger" role="status"></span>
            <div class="table-responsive mt-3"><table class="table painel-tabela align-middle mb-0"><thead><tr><th>Peça</th><th>Categoria</th><th>Estoque</th><th>Preço</th><th>Total</th></tr></thead><tbody id="tabela-produtos"><tr><td colspan="5">Carregando...</td></tr></tbody></table></div>
        </section>
        <details class="painel-caixa conta-painel mt-4" id="minha-conta" <?= $erroConta ? 'open' : '' ?>>
            <summary><strong>Minha conta</strong><span>Alterar nome, e-mail ou senha</span></summary>
            <div class="conta-conteudo">
            <?php if ($erroConta): ?><div class="alert alert-warning" role="alert"><?= escapar($erroConta) ?></div><?php endif; ?>
            <form method="post" class="row g-3">
                <?= campoToken() ?><input type="hidden" name="acao" value="atualizar_conta">
                <div class="col-md-6"><label class="form-label" for="nome-conta">Nome</label><input class="form-control" id="nome-conta" name="nome" maxlength="100" value="<?= escapar($dadosConta['nome']) ?>" required></div>
                <div class="col-md-6"><label class="form-label" for="email-conta">E-mail</label><input class="form-control" id="email-conta" name="email" type="email" maxlength="150" value="<?= escapar($dadosConta['email']) ?>" required></div>
                <div class="col-md-4"><label class="form-label" for="senha-atual">Senha atual</label><input class="form-control" id="senha-atual" name="senha_atual" type="password" maxlength="200" required></div>
                <div class="col-md-4"><label class="form-label" for="nova-senha">Nova senha</label><input class="form-control" id="nova-senha" name="nova_senha" type="password" minlength="8" maxlength="72"></div>
                <div class="col-md-4"><label class="form-label" for="confirmar-senha">Confirmar nova senha</label><input class="form-control" id="confirmar-senha" name="confirmar_senha" type="password" minlength="8" maxlength="72"></div>
                <div class="col-12"><button class="btn btn-dark">Salvar dados</button></div>
            </form>
            </div>
        </details>
    </div>
</main>
<script src="<?= $raizProjeto ?>/dist/dashboard.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
