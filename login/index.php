<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/conexao.php';
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION['usuario_id'])) {
    require_once __DIR__ . '/../includes/autenticacao.php';
    exigirLogin();
    redirecionar('/dashboard/');
}
$erroPagina = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarPost();
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
    try {
        if (!$pdo) throw new RuntimeException('Banco indisponível.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150 || $senha === '' || strlen($senha) > 200) {
            $erroPagina = 'Informe um e-mail e uma senha válidos.';
        } else {
            $consulta = $pdo->prepare('SELECT *, (bloqueado_ate > NOW()) AS bloqueado FROM usuario WHERE email = ? AND ativo = 1');
            $consulta->execute([$email]);
            $usuario = $consulta->fetch();
            if ($usuario && !$usuario['bloqueado'] && password_verify($senha, $usuario['senha'])) {
                // Troca o ID da sessão após o login para evitar reaproveitamento.
                session_regenerate_id(true);
                $_SESSION = ['usuario_id' => (int) $usuario['id'], 'usuario_nome' => $usuario['nome'],
                    'ultimo_acesso' => time(), 'token' => bin2hex(random_bytes(32))];
                $pdo->prepare('UPDATE usuario SET tentativas = 0, bloqueado_ate = NULL WHERE id = ?')->execute([$usuario['id']]);
                redirecionar('/dashboard/');
            } else {
                if ($usuario && !$usuario['bloqueado']) {
                    // Cinco erros seguidos bloqueiam a conta durante cinco minutos.
                    $pdo->prepare('UPDATE usuario SET tentativas = IF(bloqueado_ate IS NOT NULL AND bloqueado_ate <= NOW(), 1, tentativas + 1),
                        bloqueado_ate = IF(tentativas >= 5, DATE_ADD(NOW(), INTERVAL 5 MINUTE), NULL)
                        WHERE id = ?')->execute([$usuario['id']]);
                }
                $erroPagina = 'Não foi possível entrar. Confira os dados ou aguarde alguns minutos para tentar novamente.';
            }
        }
    } catch (Throwable $erro) {
        error_log('Login: ' . $erro->getMessage());
        http_response_code(503);
        $erroPagina = 'Não foi possível conectar. Tente novamente em instantes.';
    }
}
$tituloPagina = 'Portal empresa | Genilson - Parts';
$paginaAtualPublica = 'portal';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo" class="container py-4">
    <section class="card p-4 caixa-login">
        <h1 class="h4">Portal empresa</h1>
        <p class="text-secondary">Acesso aos cadastros e ao dashboard.</p>
        <?php if ($erroPagina): ?><div class="alert alert-danger" role="alert"><?= escapar($erroPagina) ?></div><?php endif; ?>
        <form method="post">
            <?= campoToken() ?>
            <label class="form-label" for="email">E-mail</label>
            <input id="email" class="form-control mb-3" name="email" type="email" maxlength="150" autocomplete="username" value="<?= escapar($email) ?>" required>
            <label class="form-label" for="senha">Senha</label>
            <input id="senha" class="form-control mb-3" name="senha" type="password" maxlength="200" autocomplete="current-password" required>
            <button class="btn btn-laranja w-100">Entrar</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
