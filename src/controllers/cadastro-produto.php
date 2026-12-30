<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imagem = $_POST['imagem'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $margem = $_POST['margem'] ?? '';
    $preco_venda = $_POST['preco_venda'] ?? '';
    $estoque = $_POST['estoque'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
}

require SRC . '/views/cadastro-produtos.php';