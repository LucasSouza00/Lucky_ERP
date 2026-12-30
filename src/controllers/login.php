<?php

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    //$user = new UserRepository();
    if(User::checkLogin($email, $senha)) {
        unset($_SESSION['erro']);
        header('Location: /principal');
        exit;
    } else {
        $_SESSION['erro'] = 'E-mail ou senha incorretos.';
        header('Location: /login');
        exit;
    }
}

require SRC . '/views/login.php';
