<?php include __DIR__ . '/layout/header.php'; ?>

<div class="caixa-login">
    <img src="/Trabalho_Lp3_escola/views/img/distintivo.svg" alt="" class="login-logo">
    <h1 class="titulo-st glitch">Criar conta</h1>
    <p class="login-subtitulo">Vire um investigador de Hawkins</p>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="/Trabalho_Lp3_escola/cadastro" method="POST">
        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" placeholder="Seu nome completo" required class="form-control">
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Seu e-mail" required class="form-control">
        </div>

        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Mínimo de 8 caracteres" minlength="8" required class="form-control">
        </div>

        <div class="form-group">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Digite a senha de novo" minlength="8" required class="form-control">
        </div>

        <button type="submit" class="btn btn-danger w-100 botao-login">Cadastrar</button>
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
            <div class="g_id_signin" data-type="standard" data-theme="filled_black" data-size="large" data-text="signup_with" data-shape="pill" data-locale="pt-BR" data-width="340"></div>
        </div>
    <?php endif; ?>

    <p class="login-rodape">Já tem uma conta? <a href="/Trabalho_Lp3_escola/login">Fazer login</a></p>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
