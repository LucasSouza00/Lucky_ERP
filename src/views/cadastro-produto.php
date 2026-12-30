
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucky ERP | Novo Produto</title>

    <link rel="stylesheet" href="/assets/css/cadastro-produto.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-brand">

                <div class="brand-icon">🛒</div>

                <div class="brand-name">
                    <h1>Lucky</h1>
                    <span>ERP</span>
                </div>

            </div>

            <nav class="sidebar-nav">

                <a href="/dashboard" class="nav-item">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>

                <a href="/produtos" class="nav-item active">
                    <span class="nav-icon">⬡</span>
                    Produtos
                    <span class="nav-arrow">›</span>
                </a>

                <a href="/vendas" class="nav-item">
                    <span class="nav-icon">🛒</span>
                    Vendas
                </a>

                <a href="/estoque" class="nav-item">
                    <span class="nav-icon">▣</span>
                    Estoque
                </a>

                <a href="/relatorios" class="nav-item">
                    <span class="nav-icon">▥</span>
                    Relatórios
                </a>

                <a href="/usuarios" class="nav-item">
                    <span class="nav-icon">♙</span>
                    Usuários
                </a>

                <a href="/configuracoes" class="nav-item">
                    <span class="nav-icon">⚙</span>
                    Configurações
                </a>

            </nav>

            <!-- USUÁRIO -->
            <div class="sidebar-bottom">

                <div class="user-profile">

                    <div class="user-avatar">
                        LC
                    </div>

                    <div class="user-info">
                        <strong>Lucas Costa</strong>
                        <span>Administrador</span>
                    </div>

                </div>

                <a href="/logout" class="logout">
                    <span>⇥</span>
                    Sair
                </a>

            </div>

        </aside>


        <!-- CONTEÚDO PRINCIPAL -->
        <main class="main-content">

            <!-- CABEÇALHO -->
            <header class="page-header">

                <div class="page-title">

                    <div class="title-icon">
                        ⬡
                    </div>

                    <div>

                        <h2>Novo Produto</h2>

                        <div class="breadcrumb">
                            <a href="/dashboard">Início</a>
                            <span>›</span>
                            <a href="/produtos">Produtos</a>
                            <span>›</span>
                            <strong>Novo Produto</strong>
                        </div>

                    </div>

                </div>

            </header>


            <!-- FORMULÁRIO -->
            <section class="form-container">

                <div class="form-heading">

                    <h3>Informações do Produto</h3>

                    <p>
                        Preencha os campos abaixo para cadastrar um novo produto.
                    </p>

                </div>


                <form action="/cadastro-produto" method="POST" enctype="multipart/form-data">


                    <!-- IMAGEM -->
                    <div class="image-section">

                        <label class="form-label">Imagem do Produto</label>

                        <div class="image-upload">
                            <div class="image-preview" id="imagePreview">
                                <span class="upload-icon">▧</span>
                                <p>Nenhuma imagem selecionada</p>
                            </div>

                            <div class="upload-info">
                                <label for="imagem" class="btn-upload"><span>↑</span>Selecionar imagem</label>

                                <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/webp" hidden>

                                <small>
                                    Formatos aceitos: JPG, PNG e WEBP.
                                </small>

                                <small>
                                    Tamanho máximo recomendado: 5 MB.
                                </small>

                            </div>

                        </div>

                    </div>


                    <div class="form-divider"></div>


                    <!-- INFORMAÇÕES BÁSICAS -->
                    <div class="form-section">

                        <h4>Dados do Produto</h4>

                        <div class="form-grid">

                            <!-- NOME -->
                            <div class="form-group full-width">
                                <label for="nome"> Nome do Produto <span>*</span></label>
                                <input type="text" name="nome" id="nome" placeholder="Ex: Controle PS5 DualSense" required>
                            </div>


                            <!-- PREÇO DE CUSTO -->
                            <div class="form-group">

                                <label for="preco_custo"> Preço de Custo <span>*</span> </label>
                                <div class="input-money">
                                    <span>R$</span>
                                    <input type="number" name="preco_custo" id="preco_custo" placeholder="0,00" min="0" step="0.01" required>
                                </div>
                            </div>


                            <!-- MARGEM -->
                            <div class="form-group">

                                <label for="margem"> Margem de Lucro <span>*</span> </label>
                                <div class="input-suffix">
                                    <input type="number" name="margem" id="margem" placeholder="Ex: 30" min="0" step="0.01" required>
                                    <span>%</span>
                                </div>
                            </div>


                            <!-- PREÇO DE VENDA -->
                            <div class="form-group">
                                <label for="preco_venda"> Preço de Venda Estimado </label>
                                <div class="input-money">
                                    <span>R$</span>
                                    <input type="text" name="preco_venda" id="preco_venda" placeholder="0,00" readonly>
                                </div>

                                <small>
                                    Calculado automaticamente.
                                </small>

                            </div>


                            <!-- ESTOQUE -->
                            <div class="form-group">
                                <label for="estoque"> Quantidade em Estoque <span>*</span> </label>
                                <input type="number" name="estoque" id="estoque" placeholder="Ex: 25" min="0" step="1" required>
                            </div>

                            <!-- DESCRIÇÃO -->
                            <div class="form-group full-width">
                                <label for="descricao"> Descrição do Produto</label>
                                <textarea name="descricao" id="descricao" rows="5" placeholder="Descreva as características do produto..."></textarea>
                            </div>
                        </div>
                    </div>


                    <!-- RODAPÉ DO FORMULÁRIO -->
                    <div class="form-footer">
                        <a href="/produtos" class="btn-cancel">Cancelar</a>
                        <button type="submit" class="btn-submit"><span>+</span>Cadastrar Produto</button>
                    </div>
                </form>

            </section>

        </main>

    </div>


    <script src="/assets/js/cadastro-produto.js"></script>

</body>

</html>
