<?php include __DIR__ . '/layout/header.php'; ?>

<div class="caixa-login">
    <img src="/Trabalho_Lp3_escola/views/img/distintivo.svg" alt="" class="login-logo">
    <h1 class="titulo-st glitch">Bem-vindo de volta</h1>
    <p class="login-subtitulo">Entre com sua conta para continuar</p>

    <?php if ($sucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="/Trabalho_Lp3_escola/login" method="POST">
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Seu e-mail" required class="form-control">
        </div>

        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Sua senha" required class="form-control">
        </div>

        <button type="submit" class="btn btn-danger w-100 botao-login">Entrar</button>
    </form>

    <?php if (Google::$clientId != ''): ?>
        <div class="divisor"><span>ou</span></div>
        <script src="https://accounts.google.com/gsi/client" async></script>
        <div id="g_id_onload"
            data-client_id="<?= htmlspecialchars(Google::$clientId) ?>"
            data-login_uri="http://<?= $_SERVER['HTTP_HOST'] ?>/Trabalho_Lp3_escola/login/google"
            data-auto_prompt="false">
        </div>
        <div class="botao-google">
            <div class="g_id_signin" data-type="standard" data-theme="filled_black" data-size="large" data-text="signin_with" data-shape="pill" data-locale="pt-BR" data-width="340"></div>
        </div>
    <?php endif; ?>

    <p class="login-rodape">Não tem uma conta? <a href="/Trabalho_Lp3_escola/cadastro">Cadastre-se</a></p>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
