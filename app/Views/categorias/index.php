<div class="page-heading">
    <div>
        <p class="eyebrow">ORGANIZAÇÃO DO CATÁLOGO</p>
        <h1>Categorias</h1>
        <p class="muted">Agrupe seus produtos por tipo, setor ou fornecedor.</p>
    </div>
    <a class="button primary" href="/categorias/novo">+ Nova categoria</a>
</div>

<section class="card" aria-label="Lista de categorias">
    <form class="search" method="get" action="/categorias">
        <div class="search-field">
            <label for="busca">Buscar por nome</label>
            <input id="busca" name="busca" type="search" maxlength="60" value="<?= e($busca) ?>" placeholder="Ex.: papelaria">
        </div>
        <button class="button secondary" type="submit">Buscar</button>
        <?php if ($busca !== ''): ?>
            <a class="text-link" href="/categorias">Limpar</a>
        <?php endif; ?>
    </form>

    <?php if ($categorias === []): ?>
        <div class="empty-state">
            <h2>Nenhuma categoria encontrada</h2>
            <p class="muted">Crie uma categoria para começar a cadastrar produtos.</p>
            <a class="button secondary" href="/categorias/novo">Cadastrar categoria</a>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <caption><?= count($categorias) ?> categoria(s) encontrada(s)</caption>
                <thead>
                <tr>
                    <th scope="col">Categoria</th>
                    <th scope="col">Produtos</th>
                    <th scope="col" class="align-right">Ações</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($categorias as $categoria): ?>
                    <tr>
                        <td>
                            <strong><?= e($categoria['nome']) ?></strong>
                            <small><?= $categoria['descricao'] !== null ? e($categoria['descricao']) : 'Sem descrição' ?></small>
                        </td>
                        <td><a class="badge" href="/produtos?categoria=<?= $categoria['id'] ?>"><?= $categoria['total_produtos'] ?> produto(s)</a></td>
                        <td>
                            <div class="actions">
                                <a class="text-link" href="/categorias/<?= $categoria['id'] ?>/editar"
                                   aria-label="Editar <?= e($categoria['nome']) ?>">Editar</a>
                                <form method="post" action="/categorias/<?= $categoria['id'] ?>"
                                      data-confirm="Excluir esta categoria? Esta ação não pode ser desfeita.">
                                    <?= csrf_campo() ?>
                                    <?= metodo_campo('DELETE') ?>
                                    <button class="delete" type="submit" aria-label="Excluir <?= e($categoria['nome']) ?>">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
