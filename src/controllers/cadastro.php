<?php

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $url_img = dirname(__DIR__) . 'public\assets\imgs\imgs-perfil\no_img_user.png';
    $user = new User(
        $_POST['nome'],
        $_POST['email'],
        $_POST['senha'],
        $_POST['data_nascimento'],
        $url_img
    );

    if(User::registerDB($user)) {
        header('Location: /principal');
        exit;
    }
}

require SRC . '/views/cadastro.php';