<?php include __DIR__ . '/layout/header.php'; ?>

<section class="banner">
    <img src="/Trabalho_Lp3_escola/views/img/banner-hawkins.jpg" alt="Bem-vindo a Hawkins">
    <div class="banner-acoes">
        <a href="/Trabalho_Lp3_escola/submundo" class="btn btn-danger">Entrar no Mundo Invertido →</a>
        <a href="/Trabalho_Lp3_escola/mapa" class="btn btn-outline-light">Explorar o mapa</a>
    </div>
</section>

<p class="texto-maquina text-center mt-4">
    &gt; Hawkins, Indiana. Pessoas estão desaparecendo e criaturas foram vistas na floresta.<br>
    &gt; Este portal reúne tudo o que os investigadores descobriram até agora.
</p>

<section class="numeros">
    <a href="/Trabalho_Lp3_escola/arquivos#desaparecidos" class="numero">
        <strong class="contador" data-total="<?= count($aindaDesaparecidos) ?>">0</strong>
        <span>Desaparecidos</span>
    </a>
    <a href="/Trabalho_Lp3_escola/submundo" class="numero">
        <strong class="contador" data-total="<?= count($monstros) ?>">0</strong>
        <span>Monstros</span>
    </a>
    <a href="/Trabalho_Lp3_escola/mapa" class="numero">
        <strong class="contador" data-total="<?= count($locais) ?>">0</strong>
        <span>Locais</span>
    </a>
</section>

<section class="secao luzes-natal">
    <h2 class="titulo-st">Fale com o Mundo Invertido</h2>
    <p class="texto-maquina">&gt; Joyce usou luzes de Natal para conversar com o Will. Escreva uma mensagem e veja as letras acenderem.</p>

    <div class="parede">
        <?php foreach (range('A', 'Z') as $i => $letra): ?>
            <div class="letra" id="letra-<?= $letra ?>">
                <span class="lampada cor-<?= $i % 5 ?>"></span>
                <b><?= $letra ?></b>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enviar-mensagem">
        <input type="text" id="mensagem" class="form-control" maxlength="15" placeholder="Ex: CORRA" value="CORRA">
        <button type="button" class="btn btn-danger" onclick="enviarMensagem()">Enviar mensagem</button>
    </div>
</section>


<section class="secao chamada-arquivos">
    <div class="chamada-texto">
        <span class="carimbo">Confidencial</span>
        <h2 class="titulo-st">Arquivos da investigação</h2>
        <p class="texto-maquina">&gt; Fichas completas dos desaparecidos de Hawkins, com fotos, datas, locais e os monstros suspeitos.</p>
        <a href="/Trabalho_Lp3_escola/arquivos" class="btn btn-danger">Abrir os arquivos →</a>
    </div>
    <div class="chamada-fotos">
        <?php $contador = 0; ?>
        <?php foreach ($desaparecidos as $pessoa): ?>
            <?php
            if (empty($pessoa['imagem'])) {
                continue;
            }
            $contador++;
            if ($contador > 3) {
                break;
            }
            ?>
            <img src="/Trabalho_Lp3_escola/uploads/desaparecidos/<?= rawurlencode($pessoa['imagem']) ?>" alt="<?= htmlspecialchars($pessoa['nome']) ?>">
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/layout/footer.php'; ?>
