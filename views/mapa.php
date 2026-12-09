<?php include __DIR__ . '/layout/header.php'; ?>

<?php
$nomesTipo = ['seguro' => 'Seguro', 'alerta' => 'Alerta', 'perigo' => 'Perigo'];

$fichas = [];
foreach ($locais as $numero => $local) {
    $monstrosAqui = [];
    foreach ($monstros as $m) {
        if ($m['id_local'] == $local['id']) {
            $monstrosAqui[] = $m;
        }
    }

    $desaparecidosAqui = [];
    foreach ($desaparecidos as $d) {
        if ($d['id_local'] == $local['id']) {
            $desaparecidosAqui[] = $d;
        }
    }

    $fichas[] = [
        'numero' => $numero + 1,
        'local' => $local,
        'monstros' => $monstrosAqui,
        'desaparecidos' => $desaparecidosAqui,
    ];
}
?>

<div class="text-center mb-4">
    <h1 class="titulo-st glitch">Mapa de Hawkins</h1>
    <p class="texto-maquina">&gt; Clique em um ponto do mapa ou em um lugar da lista para ver o que aconteceu lá.</p>
    <p class="legenda">
        <span class="selo selo-seguro">Seguro</span>
        <span class="selo selo-alerta">Alerta</span>
        <span class="selo selo-perigo">Perigo</span>
    </p>
</div>

<div class="mapa-layout">
    <div class="mapa">
        <?php foreach ($fichas as $ficha): ?>
            <button type="button" class="pino <?= $ficha['local']['tipo'] ?>" id="pino-<?= $ficha['local']['id'] ?>"
                style="left: <?= (int) $ficha['local']['pos_x'] ?>%; top: <?= (int) $ficha['local']['pos_y'] ?>%;"
                onclick="mostrarLocal(<?= $ficha['local']['id'] ?>)" title="<?= htmlspecialchars($ficha['local']['nome']) ?>">
                <?= $ficha['numero'] ?>
                <span><?= htmlspecialchars($ficha['local']['nome']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <aside class="lista-locais">
        <h5>Lugares de Hawkins</h5>
        <?php foreach ($fichas as $ficha): ?>
            <button type="button" class="item-local" id="item-<?= $ficha['local']['id'] ?>" onclick="mostrarLocal(<?= $ficha['local']['id'] ?>)">
                <span class="numero-local <?= $ficha['local']['tipo'] ?>"><?= $ficha['numero'] ?></span>
                <span class="item-texto">
                    <strong><?= htmlspecialchars($ficha['local']['nome']) ?></strong>
                    <small><?= count($ficha['monstros']) ?> monstro(s) · <?= count($ficha['desaparecidos']) ?> sumiço(s)</small>
                </span>
            </button>
        <?php endforeach; ?>
    </aside>
</div>

<?php foreach ($fichas as $i => $ficha): ?>
    <section class="info-local <?= $i == 0 ? '' : 'escondido' ?>" id="info-<?= $ficha['local']['id'] ?>">
        <div class="info-topo">
            <span class="numero-local grande <?= $ficha['local']['tipo'] ?>"><?= $ficha['numero'] ?></span>
            <div>
                <h3><?= htmlspecialchars($ficha['local']['nome']) ?></h3>
                <span class="selo selo-<?= $ficha['local']['tipo'] ?>"><?= $nomesTipo[$ficha['local']['tipo']] ?? $ficha['local']['tipo'] ?></span>
            </div>
        </div>

        <?php if (!empty($ficha['local']['imagem'])): ?>
            <img src="/Trabalho_Lp3_escola/uploads/locais/<?= rawurlencode($ficha['local']['imagem']) ?>" alt="<?= htmlspecialchars($ficha['local']['nome']) ?>" class="info-imagem">
        <?php endif; ?>

        <p class="info-descricao"><?= htmlspecialchars($ficha['local']['descricao'] ?? '') ?></p>

        <div class="info-colunas">
            <div class="info-bloco">
                <h5>Monstros vistos aqui <span><?= count($ficha['monstros']) ?></span></h5>
                <?php foreach ($ficha['monstros'] as $m): ?>
                    <p><?= htmlspecialchars($m['nome']) ?> <small class="perigo"><?= str_repeat('■', $m['perigo']) ?></small></p>
                <?php endforeach; ?>
                <?php if (!$ficha['monstros']): ?><p class="text-muted">Nenhum monstro visto.</p><?php endif; ?>
            </div>

            <div class="info-bloco">
                <h5>Sumiram aqui <span><?= count($ficha['desaparecidos']) ?></span></h5>
                <?php foreach ($ficha['desaparecidos'] as $d): ?>
                    <p><?= htmlspecialchars($d['nome']) ?> <small><?= htmlspecialchars($d['situacao']) ?></small></p>
                <?php endforeach; ?>
                <?php if (!$ficha['desaparecidos']): ?><p class="text-muted">Nenhum desaparecimento.</p><?php endif; ?>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
