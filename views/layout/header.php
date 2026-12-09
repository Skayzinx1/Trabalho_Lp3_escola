<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'Início') ?> | Stranger Things</title>
    <link rel="icon" href="/Trabalho_Lp3_escola/views/img/distintivo.svg" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&family=Oswald:wght@400;600&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Trabalho_Lp3_escola/views/css/style.css">
</head>

<body class="<?= $classeBody ?? '' ?>">
    <header class="main-header">
        <div class="container">
            <a href="/Trabalho_Lp3_escola/" class="logo">
                <img src="/Trabalho_Lp3_escola/views/img/distintivo.svg" alt="">
                <span>Stranger Things</span>
            </a>

            <?php if (isset($_SESSION['usuario'])): ?>
                <?php $primeiroNome = explode(' ', $_SESSION['usuario']['nome'])[0]; ?>

                <nav class="menu-site">
                    <a href="/Trabalho_Lp3_escola/">Início</a>
                    <a href="/Trabalho_Lp3_escola/submundo">Mundo Invertido</a>
                    <a href="/Trabalho_Lp3_escola/arquivos">Arquivos</a>
                    <a href="/Trabalho_Lp3_escola/mapa">Mapa</a>
                    <a href="/Trabalho_Lp3_escola/sobre">Sobre</a>
                </nav>

                <nav class="menu-usuario">
                    <span class="nome-usuario">Olá, <?= htmlspecialchars($primeiroNome) ?></span>
                    <?php if (isset($_SESSION['usuario']['tipo']) && $_SESSION['usuario']['tipo'] == 'admin'): ?>
                        <a href="/Trabalho_Lp3_escola/painel" class="btn btn-outline-danger btn-sm">Painel</a>
                    <?php endif; ?>
                    <a href="/Trabalho_Lp3_escola/sair">Sair</a>
                </nav>
            <?php endif; ?>
        </div>
    </header>
    <main class="container">
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="alert alert-success mt-3"><?= htmlspecialchars($_SESSION['mensagem']) ?></div>
            <?php unset($_SESSION['mensagem']); ?>
        <?php endif; ?>
