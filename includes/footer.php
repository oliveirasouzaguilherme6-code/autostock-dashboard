<?php if ($modoDashboard ?? false): ?>
<footer class="rodape-admin"><div class="container"><span>Genilson Parts · Painel administrativo</span><span>Feito por Guilherme Oliveira</span></div></footer>
<?php else: ?>
<footer id="rodape" class="rodape-minimo mt-5">
    <div class="container rodape-conteudo">
        <div class="rodape-marca">
            <img src="<?= $raizProjeto ?>/assets/img/logo-header-preto.png" alt="Genilson Parts">
            <p>Peças automotivas com atendimento e confirmação pelo WhatsApp.</p>
        </div>
        <div class="rodape-bloco"><strong>Contato</strong><a href="https://wa.me/5544997573991" target="_blank" rel="noopener noreferrer">(44) 99757-3991</a><a href="mailto:genilsonpinturas141@gmail.com">genilsonpinturas141@gmail.com</a></div>
        <div class="rodape-bloco"><strong>Onde estamos</strong><span>Rua Luiz da Silva Résio, 141</span><span>Jardim Lar Paraná · Campo Mourão – PR</span></div>
    </div>
    <div class="container rodape-base-minima">
        <span>Genilson - Parts · Extensão da Genilson Pinturas</span>
        <span>CNPJ 22.806.204/0001-57</span>
        <a href="<?= $raizProjeto ?>/login/">Portal empresa</a>
        <span>Feito por Guilherme Oliveira</span>
    </div>
</footer>
<?php endif; ?>
</body>
</html>
