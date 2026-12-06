<div class="narrow">
    <a class="back-link" href="/categorias">← Voltar para categorias</a>

    <div class="page-heading">
        <div>
            <p class="eyebrow">CATEGORIAS</p>
            <h1><?= e($titulo) ?></h1>
            <p class="muted">O nome é obrigatório e não pode se repetir.</p>
        </div>
    </div>

    <form class="card product-form" method="post" action="<?= e($acao) ?>">
        <?= csrf_campo() ?>
        <?php if ($metodo !== 'POST'): ?>
            <?= metodo_campo($metodo) ?>
        <?php endif; ?>

        <?php if ($erros !== []): ?>
            <div class="alert error" role="alert">Revise os campos destacados antes de salvar.</div>
        <?php endif; ?>

        <div class="field">
            <label for="nome">Nome da categoria</label>
            <input id="nome" name="nome" type="text" required maxlength="60" placeholder="Ex.: Papelaria"
                   value="<?= e($categoria['nome']) ?>" class="<?= isset($erros['nome']) ? 'invalid' : '' ?>"
                   aria-describedby="nome-erro">
            <?= erro_campo($erros, 'nome') ?>
        </div>

        <div class="field">
            <label for="descricao">Descrição <span class="optional">(opcional)</span></label>
            <textarea id="descricao" name="descricao" rows="3" maxlength="255"
                      placeholder="Ex.: Cadernos, canetas e materiais de escritório"
                      class="<?= isset($erros['descricao']) ? 'invalid' : '' ?>"
                      aria-describedby="descricao-erro"><?= e($categoria['descricao'] ?? '') ?></textarea>
            <?= erro_campo($erros, 'descricao') ?>
        </div>

        <div class="form-actions">
            <a class="button secondary" href="/categorias">Cancelar</a>
            <button class="button primary" type="submit">Salvar categoria</button>
        </div>
    </form>
</div>
