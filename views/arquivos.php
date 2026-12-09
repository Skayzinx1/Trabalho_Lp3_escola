<?php include __DIR__ . '/layout/header.php'; ?>

<div class="text-center mb-4">
    <h1 class="titulo-st glitch">Arquivos de Hawkins</h1>
    <p class="texto-maquina">&gt; Fichas oficiais da Delegacia de Hawkins.</p>
</div>

<form method="get" action="/Trabalho_Lp3_escola/arquivos" class="filtro-local">
    <label for="filtro-local">Filtrar por local:</label>
    <select name="local" id="filtro-local" class="form-select" onchange="this.form.submit()">
        <option value="">Todos os locais</option>
        <?php foreach ($locais as $local): ?>
            <option value="<?= $local['id'] ?>" <?= $idLocal == $local['id'] ? 'selected' : '' ?>><?= htmlspecialchars($local['nome']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if ($idLocal): ?>
        <a href="/Trabalho_Lp3_escola/arquivos" class="limpar-filtro">Limpar filtro</a>
    <?php endif; ?>
</form>

<div class="abas">
    <?php foreach ($categorias as $chave => $categoria): ?>
        <button type="button" class="aba aba-<?= $categoria['cor'] ?> <?= $chave == 'desaparecidos' ? 'ativa' : '' ?>" id="aba-<?= $chave ?>" onclick="mostrarAba('<?= $chave ?>')">
            <?= $categoria['titulo'] ?> <span><?= count($categoria['fichas']) ?></span>
        </button>
    <?php endforeach; ?>
</div>

<?php foreach ($categorias as $chave => $categoria): ?>
    <section class="painel-aba <?= $chave == 'desaparecidos' ? '' : 'escondido' ?>" id="painel-<?= $chave ?>">
        <div class="ferramentas">
            <p class="descricao-aba"><span class="selo selo-<?= $categoria['cor'] ?>"><?= $categoria['titulo'] ?></span> <?= $categoria['descricao'] ?></p>
            <input type="search" class="form-control busca" placeholder="Buscar pelo nome..." oninput="buscar(this.value, '<?= $chave ?>')">
        </div>

        <div class="fichas">
            <?php foreach ($categoria['fichas'] as $pessoa): ?>
                <article class="ficha" data-nome="<?= htmlspecialchars(mb_strtolower($pessoa['nome'])) ?>">
                    <img src="<?= !empty($pessoa['imagem']) ? '/Trabalho_Lp3_escola/uploads/desaparecidos/' . rawurlencode($pessoa['imagem']) : '/Trabalho_Lp3_escola/views/img/silhueta.svg' ?>" alt="<?= htmlspecialchars($pessoa['nome']) ?>">
                    <div class="ficha-corpo">
                        <div class="ficha-topo">
                            <h4><?= htmlspecialchars($pessoa['nome']) ?></h4>
                            <span class="selo selo-<?= $categoria['cor'] ?>"><?= htmlspecialchars($pessoa['situacao']) ?></span>
                        </div>

                        <dl class="ficha-dados">
                            <dt>Idade</dt>
                            <dd><?= $pessoa['idade'] ? $pessoa['idade'] . ' anos' : 'Não informada' ?></dd>

                            <dt>Desapareceu em</dt>
                            <dd><?= $pessoa['data_desaparecimento'] ? date('d/m/Y', strtotime($pessoa['data_desaparecimento'])) : 'Data desconhecida' ?></dd>

                            <dt>Local</dt>
                            <dd><?= htmlspecialchars($pessoa['local'] ?? 'Desconhecido') ?></dd>

                            <dt>Suspeito</dt>
                            <dd class="suspeito"><?= htmlspecialchars($pessoa['monstro'] ?? 'Nenhum') ?></dd>
                        </dl>

                        <p class="ficha-descricao"><?= htmlspecialchars($pessoa['descricao'] ?? '') ?></p>
                        <a href="/Trabalho_Lp3_escola/arquivos/ver?id=<?= $pessoa['id'] ?>" class="ver-ficha">Ver ficha completa →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="nada-encontrado <?= empty($categoria['fichas']) ? 'mostrar' : '' ?>" id="nada-<?= $chave ?>">Nenhuma ficha nesta categoria.</p>
    </section>
<?php endforeach; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
