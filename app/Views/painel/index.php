<div class="page-heading">
    <div>
        <p class="eyebrow">PAINEL</p>
        <h1>Olá, <?= e($nome) ?>!</h1>
        <p class="muted">Resumo do seu estoque.</p>
    </div>
    <a class="button primary" href="/produtos/novo">+ Novo produto</a>
</div>

<section class="stats" aria-label="Indicadores do estoque">
    <a class="card stat" href="/produtos">
        <span class="stat-label">Produtos cadastrados</span>
        <strong class="stat-value"><?= $resumo['total_produtos'] ?></strong>
    </a>
    <a class="card stat" href="/categorias">
        <span class="stat-label">Categorias</span>
        <strong class="stat-value"><?= $totalCategorias ?></strong>
    </a>
    <div class="card stat">
        <span class="stat-label">Unidades em estoque</span>
        <strong class="stat-value"><?= number_format($resumo['total_unidades'], 0, ',', '.') ?></strong>
    </div>
    <div class="card stat">
        <span class="stat-label">Valor total em estoque</span>
        <strong class="stat-value"><?= moeda($resumo['valor_estoque']) ?></strong>
    </div>
</section>

<?php if ($resumo['sem_estoque'] > 0): ?>
    <div class="alert warning" role="status">
        <?= $resumo['sem_estoque'] ?> produto(s) sem estoque. <a class="text-link" href="/produtos">Ver produtos</a>
    </div>
<?php endif; ?>

<?php if ($totalCategorias === 0): ?>
    <section class="card empty-state">
        <h2>Comece pelo catálogo</h2>
        <p class="muted">Crie uma categoria e depois cadastre seus produtos.</p>
        <a class="button primary" href="/categorias/novo">Criar primeira categoria</a>
    </section>
<?php endif; ?>
