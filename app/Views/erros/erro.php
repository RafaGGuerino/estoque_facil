<section class="card empty-state error-page">
    <p class="eyebrow">ERRO <?= e($status) ?></p>
    <h1><?= $status === 404 ? 'Página ou registro não encontrado' : 'Não foi possível concluir a solicitação' ?></h1>
    <p class="muted"><?= e($mensagem) ?></p>
    <a class="button primary" href="/">Voltar ao início</a>
</section>
