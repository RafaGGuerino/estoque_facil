<section class="card auth-card">
    <p class="eyebrow">NOVA CONTA</p>
    <h1>Criar conta</h1>
    <p class="muted">Cada conta tem seu próprio catálogo de categorias e produtos.</p>

    <?php if ($erros !== []): ?>
        <div class="alert error" role="alert">Revise os campos destacados.</div>
    <?php endif; ?>

    <form method="post" action="/cadastro" class="auth-form">
        <?= csrf_campo() ?>
        <div class="field">
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" required maxlength="100" autocomplete="name"
                   value="<?= e($dados['nome'] ?? '') ?>" class="<?= isset($erros['nome']) ? 'invalid' : '' ?>" autofocus>
            <?= erro_campo($erros, 'nome') ?>
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required maxlength="150" autocomplete="email"
                   value="<?= e($dados['email'] ?? '') ?>" class="<?= isset($erros['email']) ? 'invalid' : '' ?>">
            <?= erro_campo($erros, 'email') ?>
        </div>
        <div class="form-grid">
            <div class="field">
                <label for="senha">Senha</label>
                <input id="senha" name="senha" type="password" required minlength="8" maxlength="72"
                       autocomplete="new-password" class="<?= isset($erros['senha']) ? 'invalid' : '' ?>">
                <?= erro_campo($erros, 'senha') ?>
            </div>
            <div class="field">
                <label for="senha_confirmacao">Confirmar senha</label>
                <input id="senha_confirmacao" name="senha_confirmacao" type="password" required minlength="8" maxlength="72"
                       autocomplete="new-password" data-confirma="senha"
                       class="<?= isset($erros['senha_confirmacao']) ? 'invalid' : '' ?>">
                <?= erro_campo($erros, 'senha_confirmacao') ?>
            </div>
        </div>
        <p class="hint">Mínimo de 8 caracteres.</p>
        <button class="button primary full" type="submit">Criar conta</button>
    </form>

    <p class="auth-switch">Já tem conta? <a class="text-link" href="/login">Entrar</a></p>
</section>
