<?php
require_once __DIR__ . '/../includes/funcoes.php';
header('Cache-Control: no-store');
$nome = '';
$veiculo = '';
$mensagem = '';
$erroContato = '';
$linkMensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarPost();
    $nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
    $veiculo = is_string($_POST['veiculo'] ?? null) ? trim($_POST['veiculo']) : '';
    $mensagem = is_string($_POST['mensagem'] ?? null) ? trim($_POST['mensagem']) : '';
    if ($nome === '' || mb_strlen($nome) > 80 || mb_strlen($veiculo) > 120 || $mensagem === '' || mb_strlen($mensagem) > 1000) {
        $erroContato = 'Preencha seu nome e sua mensagem dentro dos limites indicados.';
    } else {
        // Apenas prepara o texto. O visitante confirma o envio no WhatsApp.
        $texto = "Olá! Meu nome é $nome.";
        if ($veiculo !== '') $texto .= "\nVeículo: $veiculo";
        $texto .= "\n$mensagem";
        $linkMensagem = 'https://wa.me/5544997573991?text=' . rawurlencode($texto);
    }
}
$tituloPagina = 'Contato | Genilson - Parts';
$paginaAtualPublica = 'contato';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo" class="container py-5 pagina-contato">
    <div class="cabecalho-pagina mb-4"><div><span class="rotulo-pagina">CONTATO</span><h1>Fale com a Genilson - Parts</h1><p>Consulte peças, valores e disponibilidade com a equipe.</p></div></div>
    <div class="row g-4 align-items-stretch">
        <section class="col-lg-5">
            <div class="card bloco-contato h-100">
                <h2 class="h4">Atendimento</h2>
                <p class="text-secondary">Para agilizar, informe o veículo, o ano e a peça que procura.</p>
                <div class="item-contato"><span>WhatsApp</span><a href="https://wa.me/5544997573991" target="_blank" rel="noopener noreferrer">(44) 99757-3991</a></div>
                <div class="item-contato"><span>E-mail</span><a class="text-break" href="mailto:genilsonpinturas141@gmail.com">genilsonpinturas141@gmail.com</a></div>
                <div class="item-contato"><span>Endereço</span><address>Rua Luiz da Silva Résio, 141<br>Jardim Lar Paraná<br>Campo Mourão – PR</address></div>
                <div class="item-contato"><span>CNPJ</span><strong>22.806.204/0001-57</strong></div>
                <a class="btn btn-success mt-auto" href="https://wa.me/5544997573991" target="_blank" rel="noopener noreferrer">Abrir WhatsApp</a>
            </div>
        </section>
        <section class="col-lg-7">
            <form class="card p-4 p-md-5 h-100" method="post" action="<?= $raizProjeto ?>/pages/contato.php#formulario" id="formulario">
                <h2 class="h5">Deixe sua mensagem</h2>
                <p class="small text-secondary">Preencha abaixo. Você revisa e confirma o envio no WhatsApp.</p>
                <?php if ($erroContato): ?><div class="alert alert-warning" role="alert"><?= escapar($erroContato) ?></div><?php endif; ?>
                <?php if ($linkMensagem): ?>
                    <div class="alert alert-success" role="status">Mensagem pronta! Clique para abrir o WhatsApp e confirmar o envio.<br><a class="btn btn-success mt-2" href="<?= escapar($linkMensagem) ?>" target="_blank" rel="noopener noreferrer">Continuar no WhatsApp</a></div>
                <?php endif; ?>
                <?= campoToken() ?>
                <label class="form-label" for="nome-contato">Seu nome</label>
                <input class="form-control mb-3" id="nome-contato" name="nome" autocomplete="name" maxlength="80" value="<?= escapar($nome) ?>" required>
                <label class="form-label" for="veiculo">Veículo e ano (opcional)</label>
                <input class="form-control mb-3" id="veiculo" name="veiculo" maxlength="120" placeholder="Ex.: modelo do carro, ano e versão" value="<?= escapar($veiculo) ?>">
                <label class="form-label" for="mensagem">Qual peça você procura?</label>
                <textarea class="form-control mb-3" id="mensagem" name="mensagem" rows="4" maxlength="1000" required><?= escapar($mensagem) ?></textarea>
                <button class="btn btn-dark align-self-start">Preparar mensagem</button>
            </form>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
