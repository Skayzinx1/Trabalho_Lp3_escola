function voltarAoTopo() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

window.addEventListener('scroll', function () {
    var botao = document.getElementById('voltar-topo');
    if (window.scrollY > 400) {
        botao.classList.add('mostrar');
    } else {
        botao.classList.remove('mostrar');
    }
});

var observador = new IntersectionObserver(function (itens) {
    itens.forEach(function (item) {
        if (item.isIntersecting) {
            item.target.classList.add('visivel');
            observador.unobserve(item.target);

            if (item.target.classList.contains('numeros')) {
                contarNumeros();
            }
        }
    });
}, { threshold: 0.15 });

document.querySelectorAll('.secao, .card-st, .numeros, .monstro, .membro').forEach(function (elemento) {
    elemento.classList.add('animar');
    observador.observe(elemento);
});

function contarNumeros() {
    document.querySelectorAll('.contador').forEach(function (contador) {
        var total = parseInt(contador.getAttribute('data-total'));
        var atual = 0;
        var tempo = setInterval(function () {
            atual++;
            contador.textContent = atual;
            if (atual >= total) {
                contador.textContent = total;
                clearInterval(tempo);
            }
        }, 1200 / Math.max(total, 1));
    });
}

function buscar(texto, aba) {
    var procurado = texto.toLowerCase().trim();
    var painel = document.getElementById('painel-' + aba);
    var achou = false;

    painel.querySelectorAll('.ficha').forEach(function (ficha) {
        if (ficha.getAttribute('data-nome').indexOf(procurado) !== -1) {
            ficha.style.display = '';
            achou = true;
        } else {
            ficha.style.display = 'none';
        }
    });

    if (achou) {
        document.getElementById('nada-' + aba).classList.remove('mostrar');
    } else {
        document.getElementById('nada-' + aba).classList.add('mostrar');
    }
}

function mostrarAba(nome) {
    document.querySelectorAll('.painel-aba').forEach(function (painel) {
        painel.classList.add('escondido');
    });
    document.querySelectorAll('.aba').forEach(function (aba) {
        aba.classList.remove('ativa');
    });

    document.getElementById('painel-' + nome).classList.remove('escondido');
    document.getElementById('aba-' + nome).classList.add('ativa');
}

if (document.querySelector('.painel-aba') && window.location.hash) {
    var abaDoLink = window.location.hash.replace('#', '');
    if (document.getElementById('painel-' + abaDoLink)) {
        mostrarAba(abaDoLink);
    }
}

function mostrarLocal(id) {
    document.querySelectorAll('.info-local').forEach(function (info) {
        info.classList.add('escondido');
    });
    document.querySelectorAll('.pino, .item-local').forEach(function (item) {
        item.classList.remove('selecionado');
    });

    document.getElementById('info-' + id).classList.remove('escondido');
    document.getElementById('pino-' + id).classList.add('selecionado');
    document.getElementById('item-' + id).classList.add('selecionado');

}

if (document.querySelector('.info-local')) {
    var primeiro = document.querySelector('.info-local').id.replace('info-', '');
    mostrarLocal(primeiro);
}

var piscando = false;

function enviarMensagem() {
    if (piscando) {
        return;
    }

    var texto = document.getElementById('mensagem').value.toUpperCase();
    texto = texto.normalize('NFD').replace(/[̀-ͯ]/g, '');

    var letras = [];
    for (var i = 0; i < texto.length; i++) {
        if (texto[i] >= 'A' && texto[i] <= 'Z') {
            letras.push(texto[i]);
        }
    }

    if (letras.length === 0) {
        return;
    }

    piscando = true;
    letras.forEach(function (letra, posicao) {
        setTimeout(function () {
            var lampada = document.getElementById('letra-' + letra);
            lampada.classList.add('acesa');
            setTimeout(function () {
                lampada.classList.remove('acesa');
            }, 700);
        }, posicao * 900);
    });

    setTimeout(function () {
        piscando = false;
    }, letras.length * 900);
}

if (document.getElementById('mensagem')) {
    setTimeout(enviarMensagem, 1500);
}

function revelarMonstro(arquivo) {
    document.getElementById('susto-nome').textContent = arquivo.getAttribute('data-nome');
    document.getElementById('susto-nome').setAttribute('data-text', arquivo.getAttribute('data-nome'));
    document.getElementById('susto-imagem').src = arquivo.getAttribute('data-imagem');
    document.getElementById('susto-bicho').src = arquivo.getAttribute('data-imagem');
    document.getElementById('susto-descricao').textContent = arquivo.getAttribute('data-descricao');
    document.getElementById('susto-fraqueza').textContent = arquivo.getAttribute('data-fraqueza');
    document.getElementById('susto-local').textContent = arquivo.getAttribute('data-local');

    var vitimas = arquivo.getAttribute('data-vitimas');
    document.getElementById('susto-vitimas').textContent = vitimas ? 'Ligado ao sumiço de: ' + vitimas : '';

    var perigo = parseInt(arquivo.getAttribute('data-perigo'));
    document.getElementById('susto-perigo').textContent = 'Perigo: ' + '■'.repeat(perigo) + '□'.repeat(5 - perigo);

    var susto = document.getElementById('susto');
    susto.classList.remove('aberto');
    void susto.offsetWidth;
    susto.classList.add('aberto');
    document.body.style.overflow = 'hidden';

    arquivo.classList.add('aberto');
    arquivo.querySelector('.lacre').textContent = 'Aberto';
}

function ameacaAleatoria() {
    var arquivos = document.querySelectorAll('.lacrado');
    var sorteado = arquivos[Math.floor(Math.random() * arquivos.length)];
    revelarMonstro(sorteado);
}

function fecharSusto(evento) {
    if (evento && evento.target.id !== 'susto') {
        return;
    }
    document.getElementById('susto').classList.remove('aberto');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (evento) {
    if (evento.key === 'Escape' && document.getElementById('susto')) {
        fecharSusto();
    }
});
