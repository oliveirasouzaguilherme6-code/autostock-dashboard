<?php
$raizProjeto = getenv('BASE_URL') !== false ? rtrim(getenv('BASE_URL'), '/') : '/projeto3b';
// A sessão guarda o login e as mensagens. O cookie não fica acessível ao JavaScript.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_name('genilson_parts');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'path' => $raizProjeto . '/']);
    session_start();
}

function escapar($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
function dinheiro($valor): string {
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}
function mensagem(string $texto, string $tipo = 'success'): void {
    $_SESSION['mensagem'] = ['texto' => $texto, 'tipo' => $tipo];
}
function redirecionar(string $caminho): void {
    global $raizProjeto;
    header('Location: ' . $raizProjeto . $caminho);
    exit;
}
function campoToken(): string {
    if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="token" value="' . escapar($_SESSION['token']) . '">';
}
// Evita alterações enviadas por uma página externa usando a sessão do visitante.
function validarPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['token']) || !is_string($_POST['token'] ?? null)
        || !hash_equals($_SESSION['token'] ?? '', $_POST['token'])) {
        http_response_code(403);
        exit('Não foi possível confirmar a ação. Volte à página e tente novamente.');
    }
}
function imagemProduto(?string $caminho): ?string {
    if (!$caminho || !preg_match('~^(img|uploads)/[a-zA-Z0-9_.-]+[.](jpg|jpeg|png|webp)$~i', $caminho)) return null;
    return is_file(__DIR__ . '/../' . $caminho) ? $caminho : null;
}

// O link abre uma conversa; o visitante decide se quer enviar a mensagem.
function linkWhatsApp(string $produto): string {
    return 'https://wa.me/5544997573991?text=' . rawurlencode('Olá! Tenho interesse na peça ' . $produto . '. Pode me passar mais informações?');
}
