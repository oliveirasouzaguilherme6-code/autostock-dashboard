<?php
// Executar uma única vez pelo terminal, nunca pelo navegador.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../includes/conexao.php';
try {
    if (!$pdo) throw new RuntimeException('Banco indisponível.');
    if ((int) $pdo->query('SELECT COUNT(*) FROM usuario')->fetchColumn() > 0) {
        exit("Já existe um administrador. Nenhuma senha foi alterada.\n");
    }
    $email = 'admin@genilsonparts.local';
    $senha = 'Parts-' . bin2hex(random_bytes(6));
    $consulta = $pdo->prepare('INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)');
    $consulta->execute(['Administrador', $email, password_hash($senha, PASSWORD_DEFAULT)]);
    echo "Administrador criado. Guarde estes dados:\nE-mail: $email\nSenha: $senha\n";
} catch (Throwable $erro) {
    error_log($erro->getMessage());
    fwrite(STDERR, "Não foi possível criar o administrador. Confira a conexão e execute database/login.sql.\n");
    exit(1);
}
