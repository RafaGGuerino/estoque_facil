<div class="page-heading">
    <div>
        <p class="eyebrow">SEU CATÁLOGO, ORGANIZADO</p>
        <h1>Produtos</h1>
        <p class="muted">Cadastre produtos e acompanhe seu estoque em um só lugar.</p>
    </div>
    <a class="button primary" href="/produtos/novo">+ Novo produto</a>
</div>

<section class="card" aria-label="Catálogo de produtos">
    <form class="search" method="get" action="/produtos">
        <div class="search-field">
            <label for="busca">Buscar por nome</label>
            <input id="busca" name="busca" type="search" maxlength="100" value="<?= e($busca) ?>" placeholder="Ex.: caderno">
        </div>
        <div class="filter-field">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id'] ?>"<?= $categoriaId === (int) $categoria['id'] ? ' selected' : '' ?>>
                        <?= e($categoria['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="button secondary" type="submit">Filtrar</button>
        <?php if ($busca !== '' || $categoriaId !== null): ?>
            <a class="text-link" href="/produtos">Limpar</a>
        <?php endif; ?>
    </form>

    <?php if ($produtos === []): ?>
        <div class="empty-state">
            <h2>Nenhum produto encontrado</h2>
            <p class="muted">Cadastre um produto ou tente buscar por outro nome.</p>
            <a class="button secondary" href="/produtos/novo">Cadastrar produto</a>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <caption><?= count($produtos) ?> produto(s) encontrado(s)</caption>
                <thead>
                <tr>
                    <th scope="col">Produto</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Preço</th>
                    <th scope="col">Estoque</th>
                    <th scope="col" class="align-right">Ações</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><strong><?= e($produto['nome']) ?></strong><small>Código #<?= $produto['id'] ?></small></td>
                        <td><span class="badge"><?= e($produto['categoria_nome']) ?></span></td>
                        <td class="no-wrap"><?= moeda($produto['preco']) ?></td>
                        <td>
                            <span class="<?= $produto['quantidade'] === 0 ? 'stock empty-stock' : 'stock' ?>">
                                <?= $produto['quantidade'] ?> un.
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="text-link" href="/produtos/<?= $produto['id'] ?>/editar"
                                   aria-label="Editar <?= e($produto['nome']) ?>">Editar</a>
                                <form method="post" action="/produtos/<?= $produto['id'] ?>"
                                      data-confirm="Excluir este produto? Esta ação não pode ser desfeita.">
                                    <?= csrf_campo() ?>
                                    <?= metodo_campo('DELETE') ?>
                                    <button class="delete" type="submit" aria-label="Excluir <?= e($produto['nome']) ?>">Excluir</button>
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
