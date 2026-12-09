<?php
require_once __DIR__ . '/../config/Google.php';

class UsuarioController {
    private $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function inicio() {
        $this->apenasLogado();
        $titulo = 'Início';
        $monstros = (new Monstro())->listar();
        $desaparecidos = (new Desaparecido())->listar();
        $aindaDesaparecidos = (new Desaparecido())->listarPorSituacao('Desaparecido');
        $locais = (new Local())->listar();

        require __DIR__ . '/../views/home.php';
    }

    public function sobre() {
        $this->apenasLogado();
        $titulo = 'Sobre';
        require __DIR__ . '/../views/sobre.php';
    }

    public function painel() {
        $this->apenasAdmin();
        $titulo = 'Painel';
        $desaparecidos = (new Desaparecido())->listar();

        $porSituacao = [];
        foreach ($desaparecidos as $pessoa) {
            $situacao = $pessoa['situacao'];
            if (!isset($porSituacao[$situacao])) {
                $porSituacao[$situacao] = 0;
            }
            $porSituacao[$situacao]++;
        }

        $totais = [
            'locais' => count((new Local())->listar()),
            'monstros' => count((new Monstro())->listar()),
            'desaparecidos' => count($desaparecidos),
            'usuarios' => count($this->model->listar()),
        ];

        require __DIR__ . '/../views/painel.php';
    }

    public function login() {
        if (isset($_SESSION['usuario'])) {
            header('Location: /Trabalho_Lp3_escola/');
            exit;
        }

        $erro = '';
        $sucesso = '';
        $email = '';

        if (isset($_GET['cadastro'])) {
            $sucesso = 'Cadastro realizado com sucesso! Agora é só entrar.';
        }

        if (isset($_GET['erro'])) {
            $erro = 'Não foi possível entrar com o Google. Tente novamente.';
        }

        if (isset($_GET['entrar'])) {
            $erro = 'Você precisa entrar na sua conta para acessar essa página.';
        }

        if (isset($_SESSION['expirou'])) {
            $erro = 'Sua sessão expirou. Entre novamente.';
            unset($_SESSION['expirou']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];

            $usuario = $this->model->buscarPorEmail($email);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $this->entrar($usuario);
            } else {
                $erro = 'E-mail ou senha incorretos.';
            }
        }

        $titulo = 'Entrar';
        $classeBody = 'pagina-login';
        require __DIR__ . '/../views/login.php';
    }

    public function cadastro() {
        if (isset($_SESSION['usuario'])) {
            header('Location: /Trabalho_Lp3_escola/');
            exit;
        }

        $erro = '';
        $nome = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome']);
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];
            $confirmar = $_POST['confirmar_senha'];

            if ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
                $erro = 'Preencha os dados corretamente. A senha deve ter pelo menos 8 caracteres.';
            } elseif ($senha != $confirmar) {
                $erro = 'As senhas não são iguais.';
            } elseif ($this->model->buscarPorEmail($email)) {
                $erro = 'Esse e-mail já está cadastrado.';
            } else {
                $this->model->salvar($nome, $email, $senha);
                header('Location: /Trabalho_Lp3_escola/login?cadastro=ok');
                exit;
            }
        }

        $titulo = 'Criar conta';
        $classeBody = 'pagina-login';
        require __DIR__ . '/../views/cadastro.php';
    }

    public function google() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['credential']) || Google::$clientId == '') {
            header('Location: /Trabalho_Lp3_escola/login?erro=google');
            exit;
        }

        if (empty($_COOKIE['g_csrf_token']) || empty($_POST['g_csrf_token']) || $_POST['g_csrf_token'] != $_COOKIE['g_csrf_token']) {
            header('Location: /Trabalho_Lp3_escola/login?erro=google');
            exit;
        }

        $resposta = @file_get_contents('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($_POST['credential']));
        $dados = $resposta ? json_decode($resposta, true) : null;

        $valido = $dados
            && $dados['aud'] == Google::$clientId
            && in_array($dados['iss'], ['accounts.google.com', 'https://accounts.google.com'])
            && $dados['email_verified'] == 'true';

        if (!$valido) {
            header('Location: /Trabalho_Lp3_escola/login?erro=google');
            exit;
        }

        $usuario = $this->model->buscarPorEmail($dados['email']);

        if (!$usuario) {
            $nome = $dados['name'] ?? $dados['email'];
            $senhaAleatoria = bin2hex(random_bytes(16));
            $this->model->salvar($nome, $dados['email'], $senhaAleatoria);
            $usuario = $this->model->buscarPorEmail($dados['email']);
        }

        $this->entrar($usuario);
    }

    public function sair() {
        session_destroy();
        header('Location: /Trabalho_Lp3_escola/login');
        exit;
    }

    private function entrar($usuario) {
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'tipo' => $usuario['tipo']
        ];
        header('Location: /Trabalho_Lp3_escola/');
        exit;
    }

    public function index() {
        $this->apenasAdmin();
        $titulo = 'Usuários';
        $usuarios = $this->model->listar();
        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function adicionar() {
        $this->apenasAdmin();
        $erro = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nome = trim(filter_input(INPUT_POST, 'nome') ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = filter_input(INPUT_POST, 'senha') ?? '';
            $tipo = $_POST['tipo'] == 'admin' ? 'admin' : 'investigador';

            if($nome && $email && strlen($senha) >= 4) {
                if ($this->model->buscarPorEmail($email)) {
                    $erro = 'Esse e-mail já está cadastrado.';
                } else {
                    $this->model->salvar($nome, $email, $senha, $tipo);
                    $_SESSION['mensagem'] = 'Usuário cadastrado com sucesso!';
                    header('Location: /Trabalho_Lp3_escola/usuarios');
                    exit;
                }
            } else {
                $erro = 'Preencha nome, e-mail válido e senha com pelo menos 4 caracteres.';
            }
        }

        $titulo = 'Novo usuário';
        require __DIR__ . '/../views/usuarios/criar.php';
    }

    public function editar() {
        $this->apenasAdmin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $erro = null;

        if(!$id) {
            header('Location: /Trabalho_Lp3_escola/usuarios');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nome = trim(filter_input(INPUT_POST, 'nome') ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = filter_input(INPUT_POST, 'senha') ?? '';
            $tipo = $_POST['tipo'] == 'admin' ? 'admin' : 'investigador';

            if ($id == $_SESSION['usuario']['id']) {
                $tipo = 'admin';
            }

            if($nome && $email && ($senha === '' || strlen($senha) >= 4)) {
                $this->model->atualizar($id, $nome, $email, $senha ?: null, $tipo);

                if ($id == $_SESSION['usuario']['id']) {
                    $_SESSION['usuario']['nome'] = $nome;
                }

                $_SESSION['mensagem'] = 'Usuário atualizado com sucesso!';
                header('Location: /Trabalho_Lp3_escola/usuarios');
                exit;
            }
            $erro = 'Preencha nome e e-mail válido. A nova senha, se informada, precisa ter pelo menos 4 caracteres.';
        }

        $usuario = $this->model->buscarPorId($id);

        if(!$usuario) {
            header('Location: /Trabalho_Lp3_escola/usuarios');
            exit;
        }

        $titulo = 'Editar usuário';
        require __DIR__ . '/../views/usuarios/editar.php';
    }

    public function excluir() {
        $this->apenasAdmin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if($id && $id != $_SESSION['usuario']['id']) {
            $this->model->excluir($id);
            $_SESSION['mensagem'] = 'Usuário excluído com sucesso!';
        }

        header('Location: /Trabalho_Lp3_escola/usuarios');
        exit;
    }

    private function apenasLogado() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: /Trabalho_Lp3_escola/login?entrar=1');
            exit;
        }
    }

    private function apenasAdmin() {
        $this->apenasLogado();
        if ($_SESSION['usuario']['tipo'] != 'admin') {
            header('Location: /Trabalho_Lp3_escola/');
            exit;
        }
    }
}
