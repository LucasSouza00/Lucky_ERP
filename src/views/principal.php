
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucky ERP | Dashboard</title>

    <link rel="stylesheet" href="/assets/css/principal.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- MENU LATERAL -->
        <aside class="sidebar">

            <!-- LOGO -->
            <div class="sidebar-brand">

                <div class="brand-icon">
                    🛒
                </div>

                <div class="brand-name">
                    <h1>Lucky</h1>
                    <span>ERP</span>
                </div>

            </div>


            <!-- NAVEGAÇÃO -->
            <nav class="sidebar-nav">

                <a href="/dashboard" class="nav-item active">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                    <span class="nav-arrow">›</span>
                </a>

                <a href="/produtos" class="nav-item">
                    <span class="nav-icon">⬡</span>
                    Produtos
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
            <header class="dashboard-header">

                <div class="welcome">

                    <h2>Bem-vindo de volta, Lucas!</h2>

                    <p>
                        Aqui está um resumo do seu negócio hoje.
                    </p>

                </div>

                <div class="header-actions">

                    <button class="notification-btn"
                            aria-label="Notificações">
                        ♟
                        <span class="notification-dot"></span>
                    </button>

                    <div class="header-avatar">
                        LC
                    </div>

                </div>

            </header>


            <!-- INDICADORES -->
            <section class="summary-cards">

                <!-- PRODUTOS -->
                <article class="summary-card">

                    <div class="card-icon purple">
                        ⬡
                    </div>

                    <div class="card-info">

                        <span>Produtos</span>

                        <h3>245</h3>

                        <small class="positive">
                            +2% ↑
                        </small>

                    </div>

                </article>


                <!-- VENDAS -->
                <article class="summary-card">

                    <div class="card-icon green">
                        🛒
                    </div>

                    <div class="card-info">

                        <span>Vendas Hoje</span>

                        <h3>R$ 2.784,50</h3>

                        <small class="positive">
                            +12% ↑
                        </small>

                    </div>

                </article>


                <!-- TICKET MÉDIO -->
                <article class="summary-card">

                    <div class="card-icon orange">
                        ↗
                    </div>

                    <div class="card-info">

                        <span>Ticket Médio</span>

                        <h3>R$ 348,06</h3>

                        <small class="positive">
                            +8% ↑
                        </small>

                    </div>

                </article>


                <!-- ESTOQUE -->
                <article class="summary-card">

                    <div class="card-icon blue">
                        ▣
                    </div>

                    <div class="card-info">

                        <span>Estoque Baixo</span>

                        <h3>12</h3>

                        <a href="/estoque" class="card-link">
                            Ver itens →
                        </a>

                    </div>

                </article>

            </section>


            <!-- GRÁFICOS E PRODUTOS -->
            <section class="dashboard-widgets">

                <!-- GRÁFICO DE VENDAS -->
                <article class="widget sales-widget">

                    <div class="widget-header">

                        <h3>Vendas dos Últimos 7 Dias</h3>

                    </div>

                    <div class="chart-container">

                        <div class="chart-y-labels">
                            <span>4k</span>
                            <span>3k</span>
                            <span>2k</span>
                            <span>1k</span>
                            <span>0</span>
                        </div>

                        <div class="chart-area">

                            <div class="chart-grid">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <svg
                                class="sales-chart"
                                viewBox="0 0 600 230"
                                preserveAspectRatio="none"
                                role="img"
                                aria-label="Gráfico ilustrativo de vendas dos últimos sete dias"
                            >

                                <defs>
                                    <linearGradient
                                        id="chartGradient"
                                        x1="0"
                                        y1="0"
                                        x2="0"
                                        y2="1"
                                    >
                                        <stop offset="0%"
                                              stop-color="#7545e9"
                                              stop-opacity="0.25"/>

                                        <stop offset="100%"
                                              stop-color="#7545e9"
                                              stop-opacity="0.02"/>
                                    </linearGradient>
                                </defs>

                                <!-- ÁREA DO GRÁFICO -->
                                <path
                                    d="M 10 100
                                       L 105 140
                                       L 200 95
                                       L 295 55
                                       L 390 25
                                       L 485 70
                                       L 590 45
                                       L 590 230
                                       L 10 230 Z"
                                    fill="url(#chartGradient)"
                                />

                                <!-- LINHA -->
                                <polyline
                                    points="10,100 105,140 200,95 295,55 390,25 485,70 590,45"
                                    fill="none"
                                    stroke="#6034d1"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />

                                <!-- PONTOS -->
                                <g fill="#6034d1">
                                    <circle cx="10" cy="100" r="5"/>
                                    <circle cx="105" cy="140" r="5"/>
                                    <circle cx="200" cy="95" r="5"/>
                                    <circle cx="295" cy="55" r="5"/>
                                    <circle cx="390" cy="25" r="5"/>
                                    <circle cx="485" cy="70" r="5"/>
                                    <circle cx="590" cy="45" r="5"/>
                                </g>

                            </svg>

                            <!-- VALOR DESTACADO -->
                            <div class="chart-tooltip">
                                R$ 3.210,00
                            </div>

                            <!-- DIAS -->
                            <div class="chart-x-labels">

                                <div>
                                    <strong>Seg</strong>
                                    <span>08/12</span>
                                </div>

                                <div>
                                    <strong>Ter</strong>
                                    <span>09/12</span>
                                </div>

                                <div>
                                    <strong>Qua</strong>
                                    <span>10/12</span>
                                </div>

                                <div>
                                    <strong>Qui</strong>
                                    <span>11/12</span>
                                </div>

                                <div>
                                    <strong>Sex</strong>
                                    <span>12/12</span>
                                </div>

                                <div>
                                    <strong>Sáb</strong>
                                    <span>13/12</span>
                                </div>

                                <div>
                                    <strong>Dom</strong>
                                    <span>14/12</span>
                                </div>

                            </div>

                        </div>

                    </div>

                </article>


                <!-- PRODUTOS MAIS VENDIDOS -->
                <article class="widget products-widget">

                    <div class="widget-header">

                        <h3>Produtos Mais Vendidos</h3>

                    </div>


                    <div class="product-ranking">

                        <!-- PRODUTO 1 -->
                        <div class="ranking-item">

                            <div class="ranking-position">
                                1
                            </div>

                            <div class="product-image">
                                🎮
                            </div>

                            <div class="product-info">

                                <strong>Controle PS5</strong>

                                <div class="product-details">
                                    <span>42 un.</span>
                                    <strong>R$ 5.880,00</strong>
                                </div>

                            </div>

                        </div>


                        <!-- PRODUTO 2 -->
                        <div class="ranking-item">

                            <div class="ranking-position">
                                2
                            </div>

                            <div class="product-image">
                                🔌
                            </div>

                            <div class="product-info">

                                <strong>Cabo HDMI 2.0</strong>

                                <div class="product-details">
                                    <span>37 un.</span>
                                    <strong>R$ 1.295,00</strong>
                                </div>

                            </div>

                        </div>


                        <!-- PRODUTO 3 -->
                        <div class="ranking-item">

                            <div class="ranking-position">
                                3
                            </div>

                            <div class="product-image">
                                🖱️
                            </div>

                            <div class="product-info">

                                <strong>Mouse Gamer</strong>

                                <div class="product-details">
                                    <span>28 un.</span>
                                    <strong>R$ 1.120,00</strong>
                                </div>

                            </div>

                        </div>

                    </div>

                </article>

            </section>

        </main>

    </div>

</body>

</html>
