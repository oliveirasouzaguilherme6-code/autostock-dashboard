<?php
$tituloPagina = 'Nossa empresa | Genilson - Parts';
$paginaAtualPublica = 'empresa';
require __DIR__ . '/../includes/header.php';
?>
<main id="conteudo" class="container py-5 pagina-empresa">
    <div class="cabecalho-pagina mb-4"><div><span class="rotulo-pagina">NOSSA EMPRESA</span><h1>Genilson Pinturas e Genilson - Parts</h1><p>Atendimento automotivo em Campo Mourão.</p></div></div>
    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            <img class="img-fluid rounded foto-empresa" src="<?= $raizProjeto ?>/assets/img/fachada-genilson.png" width="640" height="640" alt="Fachada da Genilson Pinturas em Campo Mourão">
        </div>
        <section class="col-md-6 texto-empresa">
            <h2 class="h3 mb-3">Uma extensão da Genilson Pinturas</h2>
            <p>A Genilson - Parts apresenta peças automotivas disponíveis para consulta, principalmente itens de lataria, estrutura e iluminação.</p>
            <p>O catálogo ajuda o cliente a encontrar a peça. A confirmação de modelo, estado e disponibilidade acontece diretamente com a equipe pelo WhatsApp.</p>
            <div class="informacao-empresa"><strong>Atendimento presencial</strong><span>Rua Luiz da Silva Résio, 141<br>Jardim Lar Paraná · Campo Mourão – PR</span></div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-dark" href="<?= $raizProjeto ?>/pages/catalogo.php">Conhecer as peças</a>
                <a class="btn btn-outline-dark" href="<?= $raizProjeto ?>/pages/contato.php">Entrar em contato</a>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
