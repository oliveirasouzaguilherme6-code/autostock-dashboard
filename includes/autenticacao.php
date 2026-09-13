<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';

// A mesma proteção é usada pelas páginas administrativas e pela API.
function exigirLogin(bool $api = false): void {
    global $pdo;
    $autorizado = false;
    if (isset($_SESSION['usuario_id'], $_SESSION['ultimo_acesso'])
        && time() - $_SESSION['ultimo_acesso'] <= 1800) {
        try {
            if (!$pdo) throw new RuntimeException('Banco indisponível.');
            $consulta = $pdo->prepare('SELECT id FROM usuario WHERE id = ? AND ativo = 1');
            $consulta->execute([$_SESSION['usuario_id']]);
            $autorizado = (bool) $consulta->fetch();
        } catch (Throwable $erro) {
            error_log('Autenticação: ' . $erro->getMessage());
            http_response_code(503);
            if ($api) {
                header('Content-Type: application/json; charset=UTF-8');
                echo json_encode(['erro' => 'Não foi possível verificar o acesso. Tente novamente.']);
            } else {
                echo 'Não foi possível verificar o acesso. Tente novamente.';
            }
            exit;
        }
    }
    header('Cache-Control: no-store');
    if (!$autorizado) {
        unset($_SESSION['usuario_id'], $_SESSION['usuario_nome'], $_SESSION['ultimo_acesso']);
        if ($api) {
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['erro' => 'Entre na sua conta para acessar os dados.']);
            exit;
        }
        redirecionar('/login/');
    }
    $_SESSION['ultimo_acesso'] = time();
}
