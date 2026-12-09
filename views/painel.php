<?php include __DIR__ . '/layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario']['nome']) ?></h3>
        </div>

        <p class="texto-maquina">&gt; Tudo o que você cadastrar aqui aparece automaticamente no site.</p>

        <div class="resumo">
            <a href="/Trabalho_Lp3_escola/locais"><strong><?= $totais['locais'] ?></strong>Locais</a>
            <a href="/Trabalho_Lp3_escola/monstros"><strong><?= $totais['monstros'] ?></strong>Monstros</a>
            <a href="/Trabalho_Lp3_escola/desaparecidos"><strong><?= $totais['desaparecidos'] ?></strong>Desaparecidos</a>
            <a href="/Trabalho_Lp3_escola/usuarios"><strong><?= $totais['usuarios'] ?></strong>Usuários</a>
        </div>

        <h5 class="titulo-grafico">Desaparecidos por situação</h5>
        <div class="grafico">
            <?php foreach ($porSituacao as $situacao => $quantidade): ?>
                <?php $porcentagem = round($quantidade / $totais['desaparecidos'] * 100); ?>
                <div class="barra-linha">
                    <span class="barra-nome"><?= htmlspecialchars($situacao) ?></span>
                    <div class="barra-fundo">
                        <div class="barra <?= $situacao == 'Encontrado' ? 'barra-verde' : '' ?>" style="width: <?= $porcentagem ?>%;"></div>
                    </div>
                    <span class="barra-numero"><?= $quantidade ?> (<?= $porcentagem ?>%)</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
