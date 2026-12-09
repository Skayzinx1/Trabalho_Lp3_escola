# Stranger Things – Portal de Hawkins

Trabalho da disciplina **Laboratório de Programação 3 (LP3)**.

## Tema

Um portal da cidade de **Hawkins**, inspirado na série *Stranger Things* (Netflix). O site funciona como o arquivo da Delegacia de Hawkins: guarda as fichas de quem desapareceu, os monstros do Mundo Invertido e os lugares da cidade.

## Integrantes do grupo

- Matheus Ramos
- Maria Cecília
- Anna Clara Freitas
- Sophia Estevam

## Descrição

O sistema foi feito em **PHP orientado a objetos**, no padrão **MVC** (Model, View, Controller), com banco de dados **MySQL**, **Bootstrap 5**, CSS próprio e JavaScript puro.

### Páginas do site

| Página | O que tem |
|---|---|
| **Login / Cadastro** | Primeira tela do site. Entrar com e-mail e senha ou com a conta Google. |
| **Início** | Banner de boas-vindas, números da cidade e as luzes de Natal da Joyce que "falam" letra por letra. |
| **Mundo Invertido** | Arquivo das ameaças: ao abrir uma ficha, o monstro pula na tela. |
| **Arquivos** | Listagem das fichas com foto, nome, idade, data, local e monstro suspeito. Abas por situação (Desaparecidos, Encontrados e Não sobreviveram), **filtro por local** e busca pelo nome. |
| **Ficha completa** | Página de detalhes de cada ficha, com foto grande, relato, local e o monstro suspeito. |
| **Mapa** | Mapa de Hawkins com pinos numerados. Clicando num lugar aparecem as informações dele. |
| **Sobre** | Informações do trabalho e da equipe. |
| **Painel** | Área do administrador com os cadastros (CRUD). |

### Cadastros (CRUD) e ligação entre tabelas

O projeto tem **4 tabelas**, e cada uma tem o seu **model**, o seu **controller** e a sua **pasta de views** (com `index.php`, `criar.php` e `editar.php`):

| Tabela | Model | Controller | Views | Páginas do site no mesmo controller |
|---|---|---|---|---|
| `usuarios` | `Usuario.php` | `UsuarioController.php` | `views/usuarios/` | Login, Cadastro, Google, Sair, Início, Sobre e Painel |
| `locais` | `Local.php` | `LocalController.php` | `views/locais/` | Mapa |
| `monstros` | `Monstro.php` | `MonstroController.php` | `views/monstros/` | Mundo Invertido |
| `desaparecidos` | `Desaparecido.php` | `DesaparecidoController.php` | `views/desaparecidos/` | Arquivos |

Só o **administrador** vê o Painel e os cadastros. Cada módulo tem listar, adicionar, editar e excluir.

**Adaptação ao tema:** no sistema feito em sala, cada **produto** pertencia a uma **categoria**. Aqui, cada **ficha de desaparecido** faz o papel do produto e pertence a um **local** e a um **monstro suspeito**, que fazem o papel das categorias. O upload de imagens funciona em Desaparecidos, Monstros e Locais.

**Ligação entre as tabelas (chave estrangeira):**
- **Monstros** pertencem a um **local** (`id_local`).
- **Desaparecidos** pertencem a um **local** (`id_local`) e têm um **monstro suspeito** (`id_monstro`).

As chaves estrangeiras usam `ON DELETE SET NULL`. Se um local ou monstro for excluído, as fichas continuam, só ficam sem aquele dado.

### Estrutura de pastas

```
Trabalho_Lp3_escola/
├── index.php          rotas do site
├── .htaccess          manda todas as URLs para o index.php
├── schema.sql         banco de dados com dados de exemplo
├── config/            conexão com o banco e chave do Google
├── controllers/       4 controllers (Usuario, Local, Monstro, Desaparecido)
├── models/            4 models (Usuario, Local, Monstro, Desaparecido)
├── views/
│   ├── usuarios/      index, criar, editar
│   ├── locais/        index, criar, editar
│   ├── monstros/      index, criar, editar
│   ├── desaparecidos/ index, criar, editar
│   ├── layout/        cabeçalho, menu do painel e rodapé
│   ├── css/ js/ img/  estilo, scripts e imagens do site
│   └── home.php, login.php, cadastro.php, sobre.php, painel.php,
│       arquivos.php, mapa.php, submundo.php, 404.php
└── uploads/           imagens enviadas pelo Painel
```

### Segurança e mensagens

- Senhas guardadas com `password_hash()` e conferidas com `password_verify()`.
- Nenhuma página abre sem login: quem não entrou é mandado para a tela de login com o aviso *"Você precisa entrar na sua conta"*.
- Depois de **30 minutos sem usar** o site, a sessão expira e aparece *"Sua sessão expirou"*.
- O botão **Sair** destrói a sessão.
- Mensagens de retorno: e-mail ou senha incorretos, cadastro feito, e *"cadastrado / atualizado / excluído com sucesso"* em todos os cadastros do Painel.

## Instalação

1. Instale o **XAMPP** (com PHP 8 e MySQL/MariaDB).
2. Copie a pasta **`Trabalho_Lp3_escola`** para dentro de `C:\xampp\htdocs\`. O nome da pasta precisa ser exatamente esse.
3. Abra o **XAMPP Control Panel** e inicie o **Apache** e o **MySQL**.
4. Abra o **phpMyAdmin** em http://localhost/phpmyadmin, vá na aba **Importar**, escolha o arquivo **`schema.sql`** e clique em **Executar**. Isso cria o banco `stranger_things_db` com todos os dados de exemplo.
5. Acesse **http://localhost/Trabalho_Lp3_escola/**.

O `mod_rewrite` do Apache precisa estar ativo. No XAMPP ele já vem ligado.

Se o MySQL tiver senha, altere o arquivo `config/Database.php`.

## Credenciais de teste

| Tipo | E-mail | Senha | Acesso |
|---|---|---|---|
| **Administrador** | `lasvegas@gmail.com` | `1234` | Site inteiro + Painel (CRUD) |
| **Investigador** | `investigador@hawkins.com` | `1234` | Site inteiro, sem o Painel |

Também é possível criar uma conta nova pela página **Cadastre-se**. Toda conta nova entra como investigador.

### Login com Google

O botão **"Fazer login com o Google"** só funciona em `http://localhost` e só para os e-mails cadastrados como **usuários de teste** no Google Cloud do projeto. Para os outros, use o login com e-mail e senha.
