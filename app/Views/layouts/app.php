<?php use App\Services\AuthService; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Início') ?> | <?= e(nome_app()) ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/app.js" defer></script>
</head>
<body>
<header class="topbar">
    <div class="container">
        <a class="brand" href="/"><span class="brand-icon" aria-hidden="true">EF</span> <?= e(nome_app()) ?></a>
        <nav class="menu" aria-label="Menu principal">
            <a href="/"<?= menu_ativo('/') ?>>Início</a>
            <a href="/produtos"<?= menu_ativo('/produtos') ?>>Produtos</a>
            <a href="/categorias"<?= menu_ativo('/categorias') ?>>Categorias</a>
        </nav>
        <div class="user-area">
            <span class="header-note">Olá, <?= e(AuthService::usuarioNome()) ?></span>
            <form method="post" action="/logout">
                <?= csrf_campo() ?>
                <button class="button secondary small" type="submit">Sair</button>
            </form>
        </div>
    </div>
</header>
<main class="container">
    <?php if ($mensagem = flash('sucesso')): ?>
        <div class="alert success" role="status"><?= e($mensagem) ?></div>
    <?php endif; ?>
    <?php if ($mensagem = flash('erro')): ?>
        <div class="alert error" role="alert"><?= e($mensagem) ?></div>
    <?php endif; ?>

    <?= $conteudo ?>
</main>
<footer class="container"><?= e(nome_app()) ?> <span>Projeto acadêmico · Desenvolvimento Web · UNAERP</span></footer>
</body>
</html>
