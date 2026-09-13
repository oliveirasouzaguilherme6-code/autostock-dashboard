<?php
require_once __DIR__ . '/../includes/autenticacao.php';
exigirLogin(true);
require_once __DIR__ . '/../includes/catalogo.php';
header('Content-Type: application/json; charset=UTF-8');
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo json_encode(['erro' => 'Use GET para consultar os dados.']);
        exit;
    }
    $recurso = $_GET['recurso'] ?? 'produtos';
    if ($recurso === 'categorias') {
        $dados = $pdo->query('SELECT id, nome FROM categoria WHERE ativo = 1 ORDER BY nome')->fetchAll();
        foreach ($dados as &$categoria) $categoria['id'] = (int) $categoria['id'];
        unset($categoria);
    } elseif ($recurso === 'produtos') {
        $busca = is_string($_GET['busca'] ?? null) ? mb_substr(trim($_GET['busca']), 0, 150) : '';
        $categoria = max(0, (int) filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT));
        $pagina = max(1, min(100000, (int) filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT)));
        $tamanho = max(1, min(48, (int) (filter_input(INPUT_GET, 'tamanho', FILTER_VALIDATE_INT) ?: 12)));
        // A consulta compartilhada faz CALL na procedure do banco.
        $dados = listarProdutos($pdo, $busca, $categoria, $pagina, $tamanho);
        $dados['produtos'] = array_map('produtoJson', $dados['produtos']);
        $dados['pagina'] = $pagina;
        $dados['tamanho'] = $tamanho;
    } elseif ($recurso === 'dashboard') {
        // O painel usa a mesma procedure paginada da vitrine.
        // Reunimos as páginas para que os indicadores incluam o catálogo inteiro.
        $produtos = [];
        $pagina = 1;
        do {
            $resultado = listarProdutos($pdo, '', 0, $pagina, 48);
            $produtos = array_merge($produtos, $resultado['produtos']);
            $pagina++;
        } while ($resultado['produtos'] && count($produtos) < $resultado['total']);
        $dados = array_map('produtoJson', $produtos);
    } else {
        http_response_code(400);
        echo json_encode(['erro' => 'Consulta não reconhecida.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    // O PHP converte os arrays em JSON; o TypeScript recebe com response.json().
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $erro) {
    error_log('API: ' . $erro->getMessage());
    http_response_code(503);
    echo json_encode(['erro' => 'Não foi possível carregar os dados. Tente novamente.'], JSON_UNESCAPED_UNICODE);
}
