<?php if (!$produtos): ?>
<div class="alert alert-light border">Nenhuma peça encontrada.</div>
<?php else: ?>
<div class="row g-3">
<?php foreach ($produtos as $produto): $foto = imagemProduto($produto['imagem']); ?>
    <div class="col-6 col-md-4">
        <article class="card h-100 cartao-produto">
            <a class="link-foto" href="<?= $raizProjeto ?>/pages/produto-detalhes.php?id=<?= (int) $produto['id'] ?>" aria-label="Ver detalhes de <?= escapar($produto['produto']) ?>">
            <?php if ($foto): ?>
                <img class="foto-produto" src="<?= $raizProjeto ?>/<?= escapar($foto) ?>" alt="<?= escapar($produto['produto']) ?>" loading="lazy">
            <?php else: ?>
                <div class="foto-produto foto-vazia">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <circle cx="8" cy="9" r="1.5"/>
                        <path d="m3 17 5-5 4 4 3-3 6 6"/>
                    </svg>
                    <span>Foto não cadastrada</span>
                </div>
            <?php endif; ?>
            </a>
            <div class="card-body d-flex flex-column">
                <h2 class="nome-produto"><a href="<?= $raizProjeto ?>/pages/produto-detalhes.php?id=<?= (int) $produto['id'] ?>"><?= escapar($produto['produto']) ?></a></h2>
                <a class="small mb-3" href="<?= $raizProjeto ?>/pages/produto-detalhes.php?id=<?= (int) $produto['id'] ?>">Ver descrição da peça</a>
                <p class="preco-produto mb-2"><?= dinheiro($produto['preco']) ?></p>
                <?php if ((int) $produto['estoque'] <= 0): ?><p class="small text-secondary">Consulte a disponibilidade</p><?php endif; ?>
                <a class="btn btn-success btn-sm mt-auto" href="<?= escapar(linkWhatsApp($produto['produto'])) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </div>
        </article>
    </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
