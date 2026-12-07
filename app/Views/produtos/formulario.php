<div class="narrow">
    <a class="back-link" href="/produtos">← Voltar para produtos</a>

    <div class="page-heading">
        <div>
            <p class="eyebrow">CATÁLOGO DE PRODUTOS</p>
            <h1><?= e($titulo) ?></h1>
            <p class="muted">Preencha os dados abaixo. Todos os campos são obrigatórios.</p>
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
            <label for="nome">Nome do produto</label>
            <input id="nome" name="nome" type="text" required maxlength="100" placeholder="Ex.: Caderno universitário"
                   value="<?= e($produto['nome']) ?>" class="<?= isset($erros['nome']) ? 'invalid' : '' ?>"
                   aria-describedby="nome-erro">
            <?= erro_campo($erros, 'nome') ?>
        </div>

        <div class="field">
            <label for="categoria_id">Categoria</label>
            <select id="categoria_id" name="categoria_id" required
                    class="<?= isset($erros['categoria_id']) ? 'invalid' : '' ?>" aria-describedby="categoria_id-erro">
                <option value="">Selecione…</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id'] ?>"<?= (string) $produto['categoria_id'] === (string) $categoria['id'] ? ' selected' : '' ?>>
                        <?= e($categoria['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo($erros, 'categoria_id') ?>
        </div>

        <div class="form-grid">
            <div class="field">
                <label for="preco">Preço (R$)</label>
                <input id="preco" name="preco" type="number" required min="0.01" max="99999999.99" step="0.01"
                       placeholder="24,90"
                       value="<?= e(is_float($produto['preco']) ? number_format($produto['preco'], 2, '.', '') : $produto['preco']) ?>"
                       class="<?= isset($erros['preco']) ? 'invalid' : '' ?>" aria-describedby="preco-erro">
                <?= erro_campo($erros, 'preco') ?>
            </div>
            <div class="field">
                <label for="quantidade">Quantidade em estoque</label>
                <input id="quantidade" name="quantidade" type="number" required min="0" max="999999" step="1"
                       placeholder="30" value="<?= e($produto['quantidade']) ?>"
                       class="<?= isset($erros['quantidade']) ? 'invalid' : '' ?>" aria-describedby="quantidade-erro">
                <?= erro_campo($erros, 'quantidade') ?>
            </div>
        </div>

        <div class="form-actions">
            <a class="button secondary" href="/produtos">Cancelar</a>
            <button class="button primary" type="submit">Salvar produto</button>
        </div>
    </form>
</div>
