<?php include __DIR__ . '/layout/header.php'; ?>

<?php
$cores = ['Desaparecido' => 'perigo', 'Encontrado' => 'seguro', 'Não sobreviveu' => 'cinza'];
$cor = $cores[$pessoa['situacao']] ?? 'perigo';
?>

<a href="/Trabalho_Lp3_escola/arquivos" class="voltar-arquivos">← Voltar aos arquivos</a>

<article class="ficha-completa">
    <div class="ficha-foto">
        <img src="<?= !empty($pessoa['imagem']) ? '/Trabalho_Lp3_escola/uploads/desaparecidos/' . rawurlencode($pessoa['imagem']) : '/Trabalho_Lp3_escola/views/img/silhueta.svg' ?>" alt="<?= htmlspecialchars($pessoa['nome']) ?>">
        <span class="carimbo carimbo-<?= $cor ?>"><?= htmlspecialchars($pessoa['situacao']) ?></span>
    </div>

    <div class="ficha-info">
        <p class="texto-maquina">&gt; Ficha nº <?= str_pad($pessoa['id'], 3, '0', STR_PAD_LEFT) ?> · Delegacia de Hawkins</p>
        <h1 class="titulo-st"><?= htmlspecialchars($pessoa['nome']) ?></h1>
        <span class="selo selo-<?= $cor ?>"><?= htmlspecialchars($pessoa['situacao']) ?></span>

        <dl class="ficha-dados">
            <dt>Idade</dt>
            <dd><?= $pessoa['idade'] ? $pessoa['idade'] . ' anos' : 'Não informada' ?></dd>

            <dt>Desapareceu em</dt>
            <dd><?= $pessoa['data_desaparecimento'] ? date('d/m/Y', strtotime($pessoa['data_desaparecimento'])) : 'Data desconhecida' ?></dd>

            <dt>Local</dt>
            <dd>
                <?php if ($pessoa['local']): ?>
                    <a href="/Trabalho_Lp3_escola/mapa"><?= htmlspecialchars($pessoa['local']) ?></a>
                <?php else: ?>
                    Desconhecido
                <?php endif; ?>
            </dd>

            <dt>Suspeito</dt>
            <dd class="suspeito"><?= htmlspecialchars($pessoa['monstro'] ?? 'Nenhum') ?></dd>
        </dl>

        <h5 class="mt-4">Relato</h5>
        <p><?= nl2br(htmlspecialchars($pessoa['descricao'] ?? 'Sem relato.')) ?></p>

        <?php if ($pessoa['monstro']): ?>
            <a href="/Trabalho_Lp3_escola/submundo" class="suspeito-card">
                <?php if (!empty($pessoa['imagem_monstro'])): ?>
                    <img src="/Trabalho_Lp3_escola/uploads/monstros/<?= rawurlencode($pessoa['imagem_monstro']) ?>" alt="<?= htmlspecialchars($pessoa['monstro']) ?>">
                <?php endif; ?>
                <span>
                    <small>Monstro suspeito</small>
                    <strong><?= htmlspecialchars($pessoa['monstro']) ?></strong>
                    <em class="perigo"><?= str_repeat('■', (int) $pessoa['perigo']) ?></em>
                </span>
            </a>
        <?php endif; ?>
    </div>
</article>

<?php include __DIR__ . '/layout/footer.php'; ?>
