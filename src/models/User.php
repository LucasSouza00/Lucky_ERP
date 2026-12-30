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

    public function registerDB (User $user) {
        $conn = Database::conexao();

        $sql = "INSERT INTO usuarios (nome, email, senha, nascimento, imagem) 
                VALUES (?, ?, ?, ?, ?)";

        $nome = $user->getNome();
        $email = $user->getEmail();
        $senha = $user->getSenha();  
        $nascimento = $user->getNascimento();  
        $imagem = $user->getImagem();  

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nome, $email, $senha, $nascimento, $imagem); 

        $resultado = $stmt->execute();

        if ($resultado) {
            $id = $conn->insert_id;
             $_SESSION['usuario'] = $id;
        }
        
        $stmt->close();
        $conn->close();

        return $resultado;
    }

    public static function checkLogin(string $email, string $senha) : bool {
        $conn = Database::conexao();

        $sql = "SELECT email, senha FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if($resultado->num_rows > 0) {
            $user = $resultado->fetch_assoc();
            $_SESSION['usuario'] = $user['id'];

            return password_verify($senha, $user['senha']);    
        } else {
            return false;
        }

        $stmt->close();
        $conn->close();
    }
}