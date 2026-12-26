<?php

class UserRepository {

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
        $stmt->close();
        $conn->close();

        return $resultado;
    }

    public function checkLogin(string $email, string $senha) : bool {
        $conn = Database::conexao();

        $sql = "SELECT email, senha FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            return password_verify($senha, $user['senha']);    
        } else {
            return false;
        }
    }
}