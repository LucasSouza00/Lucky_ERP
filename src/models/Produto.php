<?php

class Produto {

    private int $id_produto;
    private string $nome_produto;
    private string $img_produto; 
    private bool $preco_custo; 
    private bool $margem;
    private bool $preco_venda; 
    private int $estoque;
    private string $descricao;

    public function __CONSTRUCT ( string $nome_produto, string $img_produto, bool $preco_custo, bool $margem, bool $preco_venda, int $estoque, string $descricao) {
        $this->nome_produto = $nome_produto;
        $this->img_produto = $img_produto;
        $this->preco_custo = $preco_custo;
        $this->margem = $margem;
        $this->preco_venda = $preco_venda;
        $this->estoque = $estoque;
        $this->descricao = $descricao;
    }

    public function getNome_produto() : string {
        return $this->nome_produto;
    }

    public function getImg_produto() : string {
        return $this->img_produto;
    }

    public function getPreco_custo() : string {
        return $this->preco_custo;
    }

    public function getMargem() : string {
        return $this->margem;
    }

    public function getPreco_venda() : string {
        return $this->preco_venda;
    }

    public function getEstoque() : string {
        return $this->estoque;
    }

    public function getDescricao() : string {
        return $this->descricao;
    }

    public function registerDB (Produto $produto) {
        $conn = Database::conexao();

        $sql = "INSERT INTO produtos (nome_produto, img_produto, preco_custo, margem, preco_venda, estoque, descricao, usuario_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $nome = $produto->getNome_produto(); 
        $img_produto = $produto->getImg_produto(); 
        $preco_custo = $produto->getPreco_custo(); 
        $margem = $produto->getMargem(); 
        $preco_venda = $produto->getPreco_venda(); 
        $estoque = $produto->getEstoque(); 
        $descricao = $produto->getDescricao(); 
        $usuario_id = $_SESSION['usuario'];

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdddisi", $nome, $img_produto, $preco_custo, $margem, $preco_venda, $estoque, $descricao, $usuario_id); 

        $resultado = $stmt->execute();
        $stmt->close();
        $conn->close();

        return $resultado;
    }

    public static function selectAllProduct() {
        $conn = Database::conexao();
        $usuario_id = $_SESSION['usuario'];
        $sql = "SELECT * FROM produtos WHERE usuario_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        $produtos = [];

        while($produto = $resultado->fetch_assoc()) {
            $produtos[] = $produto;
        }

        $stmt->close();
        $conn->close();

        return $produtos;
    }
}