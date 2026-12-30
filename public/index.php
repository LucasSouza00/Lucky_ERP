<?php
session_start();
require_once dirname(__DIR__) . '/src/config/loader.php';
require_once dirname(__DIR__) . '/src/views/produtos.php';

define('SRC', __DIR__ . '/../src');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$metodo = $_SERVER['REQUEST_METHOD'];

$rotas = [
    'GET /'          => 'login.php',
    'GET /login'     => 'login.php',
    'POST /login'    => 'login.php',
    'GET /cadastro'  => 'cadastro.php',
    'POST /cadastro' => 'cadastro.php',
    'GET /principal' => 'principal.php', 
    'GET /produtos' => 'produtos.php', 
    'GET /cadastro-produto' => 'produtos.php'
];

$rota = "$metodo $uri";

if (!isset($rotas[$rota])) {
    http_response_code(404);
    exit('Página não encontrada');
}

require SRC . '/controllers/' . $rotas[$rota]; 