<?php include __DIR__ . '/layout/header.php'; ?>

<div class="esporos"></div>

<section class="portal" id="portal">
    <h1 class="titulo-st glitch display-4">O Mundo Invertido</h1>
    <p class="texto-maquina">
        &gt; Uma versão escura e podre de Hawkins, presa no tempo.<br>
        &gt; O ar é tóxico, o céu é vermelho e as criaturas caçam no escuro.<br>
        &gt; Você tem certeza que quer atravessar?
    </p>
    <button type="button" class="botao-portal" onclick="entrarNoPortal()">Entrar no portal</button>
</section>

<section class="mundo-invertido" id="mundo-invertido">
    <div class="text-center mb-4">
        <h1 class="titulo-st glitch display-5">Arquivo das Ameaças</h1>
        <p class="texto-maquina">&gt; Os arquivos abaixo estão lacrados pelo laboratório. Clique em um deles... se tiver coragem.</p>
        <button type="button" class="btn btn-danger" onclick="ameacaAleatoria()">Ameaça aleatória</button>
    </div>

    <div class="lacrados">
        <?php foreach ($monstros as $monstro): ?>
            <?php
            $imagem = !empty($monstro['imagem']) ? '/Trabalho_Lp3_escola/uploads/monstros/' . rawurlencode($monstro['imagem']) : '/Trabalho_Lp3_escola/views/img/criatura.svg';

            $vitimas = '';
            foreach ($desaparecidos as $pessoa) {
                if ($pessoa['id_monstro'] == $monstro['id']) {
                    $vitimas .= $pessoa['nome'] . '. ';
                }
            }
            ?>
            <button type="button" class="lacrado" onclick="revelarMonstro(this)"
                data-nome="<?= htmlspecialchars($monstro['nome']) ?>"
                data-imagem="<?= $imagem ?>"
                data-perigo="<?= $monstro['perigo'] ?>"
                data-descricao="<?= htmlspecialchars($monstro['descricao'] ?? '') ?>"
                data-fraqueza="<?= htmlspecialchars($monstro['fraqueza'] ?? 'desconhecida') ?>"
                data-local="<?= htmlspecialchars($monstro['local'] ?? 'local desconhecido') ?>"
                data-vitimas="<?= htmlspecialchars($vitimas) ?>">
                <img src="<?= $imagem ?>" alt="">
                <span class="lacre">Lacrado</span>
                <span class="perigo">Perigo <?= str_repeat('■', $monstro['perigo']) ?></span>
                <small>Clique se tiver coragem</small>
            </button>
        <?php endforeach; ?>
    </div>

    <?php if (empty($monstros)): ?>
        <p class="text-center text-muted">Nenhuma criatura registrada... ainda.</p>
    <?php endif; ?>

    <p class="text-center mt-4"><a href="/Trabalho_Lp3_escola/submundo" class="btn btn-outline-danger">Voltar para Hawkins</a></p>
</section>

<div class="susto" id="susto" onclick="fecharSusto(event)">
    <div class="susto-flash"></div>
    <img class="susto-bicho" id="susto-bicho" src="" alt="">
    <div class="susto-caixa" id="susto-caixa">
        <button type="button" class="susto-fechar" onclick="fecharSusto()">✕</button>
        <img id="susto-imagem" src="" alt="">
        <div class="susto-corpo">
            <h2 id="susto-nome" class="titulo-st glitch"></h2>
            <p class="perigo" id="susto-perigo"></p>
            <p id="susto-descricao"></p>
            <p><strong>Fraqueza:</strong> <span id="susto-fraqueza"></span></p>
            <p><strong>Visto em:</strong> <span id="susto-local"></span></p>
            <p class="vitimas" id="susto-vitimas"></p>
            <button type="button" class="btn btn-danger" onclick="ameacaAleatoria()">Outra ameaça</button>
        </div>
    </div>
</div>

<script>
    function entrarNoPortal() {
        document.getElementById('portal').style.display = 'none';
        document.getElementById('mundo-invertido').classList.add('aberto');
    }
</script>

<?php include __DIR__ . '/layout/footer.php'; ?>
