
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucky ERP | Produtos</title>

    <link rel="stylesheet" href="/assets/css/produtos.css">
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


            <!-- MENU -->
            <nav class="sidebar-nav">

                <a href="/principal" class="nav-item">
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


            <!-- PERFIL -->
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


        <!-- CONTEÚDO -->
        <main class="main-content">

            <!-- CABEÇALHO -->
            <header class="page-header">

                <div class="page-title">

                    <div class="title-icon">
                        ⬡
                    </div>

                    <div>
                        <h2>Produtos</h2>

                        <div class="breadcrumb">
                            <a href="/dashboard">Início</a>
                            <span>›</span>
                            <strong>Produtos</strong>
                        </div>

                    </div>

                </div>


                <a href="/cadastro-produto" class="btn-new-product">
                    <span>+</span>
                    Novo Produto
                </a>

            </header>


            <!-- ÁREA DE PRODUTOS -->
            <section class="products-container">

                <!-- FILTROS -->
                <div class="products-filters">

                    <div class="search-box">

                        <span class="search-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 5 5"/>
                            </svg>
                        </span>

                        <input
                            type="search"
                            name="busca"
                            placeholder="Buscar por nome, código ou categoria..."
                        >

                    </div>


                    <div class="category-filter">

                        <select name="categoria">

                            <option value="">
                                Todas as Categorias
                            </option>

                            <option value="games">
                                Games
                            </option>

                            <option value="informatica">
                                Informática
                            </option>

                            <option value="acessorios">
                                Acessórios
                            </option>

                        </select>

                    </div>

                </div>


                <!-- TABELA -->
                <div class="table-container">

                    <table class="products-table">

                        <thead>

                            <tr>
                                <th>Código</th>
                                <th>Imagem</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                                <th>Preço Venda</th>
                                <th>Estoque</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>

                        </thead>


                        <tbody>

                            <!-- PRODUTO 1 -->
                            <tr>

                                <td>PRD001</td>

                                <td>
                                    <div class="product-image">
                                        🎮
                                    </div>
                                </td>

                                <td>Controle PS5</td>

                                <td>Games</td>

                                <td>R$ 349,90</td>

                                <td>25</td>

                                <td>
                                    <span class="status active">
                                        Ativo
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="/produtos/editar/1"
                                           class="btn-edit"
                                           title="Editar">
                                            ✎
                                        </a>

                                        <button type="button"
                                                class="btn-delete"
                                                title="Excluir">
                                            🗑
                                        </button>

                                    </div>
                                </td>

                            </tr>


                            <!-- PRODUTO 2 -->
                            <tr>

                                <td>PRD002</td>

                                <td>
                                    <div class="product-image">
                                        🖱️
                                    </div>
                                </td>

                                <td>Mouse Gamer</td>

                                <td>Informática</td>

                                <td>R$ 129,90</td>

                                <td>18</td>

                                <td>
                                    <span class="status active">
                                        Ativo
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="/produtos/editar/2"
                                           class="btn-edit"
                                           title="Editar">
                                            ✎
                                        </a>

                                        <button type="button"
                                                class="btn-delete"
                                                title="Excluir">
                                            🗑
                                        </button>

                                    </div>
                                </td>

                            </tr>


                            <!-- PRODUTO 3 -->
                            <tr>

                                <td>PRD003</td>

                                <td>
                                    <div class="product-image">
                                        🎧
                                    </div>
                                </td>

                                <td>Headset Gamer</td>

                                <td>Informática</td>

                                <td>R$ 199,90</td>

                                <td>8</td>

                                <td>
                                    <span class="status low-stock">
                                        Estoque Baixo
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="/produtos/editar/3"
                                           class="btn-edit"
                                           title="Editar">
                                            ✎
                                        </a>

                                        <button type="button"
                                                class="btn-delete"
                                                title="Excluir">
                                            🗑
                                        </button>

                                    </div>
                                </td>

                            </tr>


                            <!-- PRODUTO 4 -->
                            <tr>

                                <td>PRD004</td>

                                <td>
                                    <div class="product-image">
                                        🔌
                                    </div>
                                </td>

                                <td>Cabo HDMI 2.0</td>

                                <td>Acessórios</td>

                                <td>R$ 39,90</td>

                                <td>50</td>

                                <td>
                                    <span class="status active">
                                        Ativo
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="/produtos/editar/4"
                                           class="btn-edit"
                                           title="Editar">
                                            ✎
                                        </a>

                                        <button type="button"
                                                class="btn-delete"
                                                title="Excluir">
                                            🗑
                                        </button>

                                    </div>
                                </td>

                            </tr>


                            <!-- PRODUTO 5 -->
                            <tr>

                                <td>PRD005</td>

                                <td>
                                    <div class="product-image">
                                        ⌨️
                                    </div>
                                </td>

                                <td>Teclado Mecânico</td>

                                <td>Informática</td>

                                <td>R$ 299,90</td>

                                <td>12</td>

                                <td>
                                    <span class="status active">
                                        Ativo
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="/produtos/editar/5"
                                           class="btn-edit"
                                           title="Editar">
                                            ✎
                                        </a>

                                        <button type="button"
                                                class="btn-delete"
                                                title="Excluir">
                                            🗑
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- RODAPÉ DA TABELA -->
                <div class="table-footer">

                    <div class="records-info">
                        Mostrando 1 a 5 de 245 registros
                    </div>


                    <!-- PAGINAÇÃO -->
                    <div class="pagination">

                        <a href="#" class="page-arrow">
                            ‹
                        </a>

                        <a href="#" class="page-number active">
                            1
                        </a>

                        <a href="#" class="page-number">
                            2
                        </a>

                        <a href="#" class="page-number">
                            3
                        </a>

                        <span class="page-dots">...</span>

                        <a href="#" class="page-number">
                            49
                        </a>

                        <a href="#" class="page-arrow">
                            ›
                        </a>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>
