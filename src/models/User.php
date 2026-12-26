<?php

class User {
    
    private int $id; 
    private string $nome; 
    private string $email; 
    private string $senha; 
    private string $nascimento; 
    private string $imagem; 

    public function __construct(string $nome, string $email, string $senha, string $nascimento, string $imagem) {
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
        $this->nascimento = $nascimento;
        $this->imagem = $imagem;
    }

    function __destruct() {}

    public function getNome() : string {
        return $this->nome;
    }
    
    public function getEmail() : string {
        return $this->email;
    }

    public function getSenha() : string {
        return $this->senha;
    }

    public function getNascimento() : string {
        return $this->nascimento;
    }

    public function getImagem() : string {
        return $this->imagem;
    }
}