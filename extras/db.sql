USE meu_projeto;


CREATE TABLE IF NOT EXISTS usuarios (

    id INT NOT NULL AUTO_INCREMENT,

    nome VARCHAR(50) NOT NULL,

    email VARCHAR(255) NOT NULL,

    senha VARCHAR(255) NOT NULL,

    nascimento DATE NOT NULL,

    imagem VARCHAR(255) DEFAULT NULL,

    PRIMARY KEY (id)

)

CREATE TABLE IF NOT EXISTS produtos (

    id_produto INT NOT NULL AUTO_INCREMENT,

    nome_produto VARCHAR(100) NOT NULL,

    img_produto VARCHAR(255),

    preco_custo DECIMAL(10,2) NOT NULL,

    margem DECIMAL(5,2) NOT NULL,

    preco_venda DECIMAL(10,2) NOT NULL,

    estoque INT NOT NULL DEFAULT 0,

    descricao TEXT,

    usuario_id INT,
    
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)

    PRIMARY KEY (id_produto)
);
