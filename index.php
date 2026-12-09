<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (isset($_SESSION['usuario']) && isset($_SESSION['ultimo_acesso']) && time() - $_SESSION['ultimo_acesso'] > 1800) {
    session_unset();
    $_SESSION['expirou'] = true;
}
$_SESSION['ultimo_acesso'] = time();

spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/Trabalho_Lp3_escola';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

if (empty($uri)) {
    $uri = '/';
}

$rotas = [
    '/'             => ['controller' => 'UsuarioController', 'metodo' => 'inicio'],
    '/sobre'        => ['controller' => 'UsuarioController', 'metodo' => 'sobre'],
    '/painel'       => ['controller' => 'UsuarioController', 'metodo' => 'painel'],
    '/login'        => ['controller' => 'UsuarioController', 'metodo' => 'login'],
    '/cadastro'     => ['controller' => 'UsuarioController', 'metodo' => 'cadastro'],
    '/login/google' => ['controller' => 'UsuarioController', 'metodo' => 'google'],
    '/sair'         => ['controller' => 'UsuarioController', 'metodo' => 'sair'],

    '/arquivos'     => ['controller' => 'DesaparecidoController', 'metodo' => 'arquivos'],
    '/arquivos/ver' => ['controller' => 'DesaparecidoController', 'metodo' => 'ver'],
    '/submundo'     => ['controller' => 'MonstroController', 'metodo' => 'submundo'],
    '/mapa'         => ['controller' => 'LocalController', 'metodo' => 'mapa'],

    '/usuarios'           => ['controller' => 'UsuarioController', 'metodo' => 'index'],
    '/usuarios/adicionar' => ['controller' => 'UsuarioController', 'metodo' => 'adicionar'],
    '/usuarios/editar'    => ['controller' => 'UsuarioController', 'metodo' => 'editar'],
    '/usuarios/excluir'   => ['controller' => 'UsuarioController', 'metodo' => 'excluir'],

    '/locais'           => ['controller' => 'LocalController', 'metodo' => 'index'],
    '/locais/adicionar' => ['controller' => 'LocalController', 'metodo' => 'adicionar'],
    '/locais/editar'    => ['controller' => 'LocalController', 'metodo' => 'editar'],
    '/locais/excluir'   => ['controller' => 'LocalController', 'metodo' => 'excluir'],

    '/monstros'           => ['controller' => 'MonstroController', 'metodo' => 'index'],
    '/monstros/adicionar' => ['controller' => 'MonstroController', 'metodo' => 'adicionar'],
    '/monstros/editar'    => ['controller' => 'MonstroController', 'metodo' => 'editar'],
    '/monstros/excluir'   => ['controller' => 'MonstroController', 'metodo' => 'excluir'],

    '/desaparecidos'           => ['controller' => 'DesaparecidoController', 'metodo' => 'index'],
    '/desaparecidos/adicionar' => ['controller' => 'DesaparecidoController', 'metodo' => 'adicionar'],
    '/desaparecidos/editar'    => ['controller' => 'DesaparecidoController', 'metodo' => 'editar'],
    '/desaparecidos/excluir'   => ['controller' => 'DesaparecidoController', 'metodo' => 'excluir'],
];

if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
