<section class="card auth-card">
    <p class="eyebrow">BEM-VINDO DE VOLTA</p>
    <h1>Entrar</h1>
    <p class="muted">Acesse sua conta para gerenciar o estoque.</p>

    <?php if ($mensagem = flash('erro')): ?>
        <div class="alert error" role="alert"><?= e($mensagem) ?></div>
    <?php endif; ?>
    <?php if (!empty($erroLogin)): ?>
        <div class="alert error" role="alert"><?= e($erroLogin) ?></div>
    <?php endif; ?>

    <form method="post" action="/login" class="auth-form">
        <?= csrf_campo() ?>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required maxlength="150"
                   autocomplete="email" value="<?= e($email) ?>" autofocus>
        </div>
        <div class="field">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required autocomplete="current-password">
        </div>
        <button class="button primary full" type="submit">Entrar</button>
    </form>

    <p class="auth-switch">Ainda não tem conta? <a class="text-link" href="/cadastro">Criar conta</a></p>
</section>
