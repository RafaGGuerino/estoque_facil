<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? nome_app()) ?> | <?= e(nome_app()) ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/app.js" defer></script>
</head>
<body>
<main class="container narrow">
    <a class="brand standalone-brand" href="/"><span class="brand-icon" aria-hidden="true">EF</span> <?= e(nome_app()) ?></a>
    <?= $conteudo ?>
</main>
</body>
</html>
