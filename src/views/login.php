<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/login.css">
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
--><title>Lucky ERP | Login</title>
</head>

<body>
     <main class="login-container">

        <div class="login-card">

            <!-- LADO ESQUERDO -->
            <section class="login-info">

                <div class="brand brand-light">
                    <svg viewBox="0 0 64 64" class="brand-icon">
                        <path d="M5 8h8l7 37h32l7-26H17" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M22 26h33M24 35h28" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="25" cy="53" r="4" fill="none" stroke="currentColor" stroke-width="4"/>
                        <circle cx="48" cy="53" r="4" fill="none" stroke="currentColor" stroke-width="4"/>
                    </svg>

                    <div class="brand-name">
                        <h1>Lucky ERP</h1>
                    </div>
                </div>

                <div class="info-content">
                    <h2>
                        Simplificando a gestão do seu
                        <span>negócio.</span>
                    </h2>
                    <p>
                        Controle suas vendas, estoque e produtos
                        de forma fácil, rápida e segura.
                    </p>
                </div>
                <ul class="features">
                    <li>
                        <span class="feature-icon">▥</span>
                        Relatórios completos
                    </li>

                    <li>
                        <span class="feature-icon">⬡</span>
                        Controle de estoque
                    </li>

                    <li>
                        <span class="feature-icon">⬡</span>
                        Acesso seguro
                    </li>

                    <li>
                        <span class="feature-icon">ϟ</span>
                        Interface intuitiva
                    </li>

                </ul>

                <!-- ILUSTRAÇÃO -->
                <div class="illustration">

                    <div class="laptop">
                        <div class="laptop-screen">

                            <div class="dashboard-menu">
                                <span>● Lucky ERP</span>
                                <span>▰</span>
                                <span>▰</span>
                                <span>▰</span>
                                <span>▰</span>
                            </div>

                            <div class="dashboard-content">
                                <div class="dashboard-chart">
                                    <div class="chart-line">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>

                                <div class="dashboard-bars">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>

                        </div>
                        <div class="laptop-base"></div>
                    </div>

                    <div class="shopping-bag">
                        <div class="bag-handle"></div>
                        <span>🛒</span>
                    </div>

                    <div class="scanner">
                        <div class="scanner-top"></div>
                    </div>

                    <div class="package"></div>

                </div>

            </section>


            <!-- LADO DIREITO -->
            <section class="login-form-section">

                <div class="login-content">

                    <div class="brand brand-dark">
                        <svg viewBox="0 0 64 64" class="brand-icon">
                            <path d="M5 8h8l7 37h32l7-26H17" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M22 26h33M24 35h28" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="25" cy="53" r="4" fill="none" stroke="currentColor" stroke-width="4"/>
                            <circle cx="48" cy="53" r="4" fill="none" stroke="currentColor" stroke-width="4"/>
                        </svg>

                        <div class="brand-name">
                            <h1>Lucky ERP</h1>
                        </div>
                    </div>

                    <div class="form-header">
                        <h2>Bem-vindo de volta!</h2>
                        <p>Faça login para acessar seu painel.</p>
                    </div>

                    <form action="/login" method="POST">
                        <!-- E-MAIL -->
                        <div class="input-group">

                            <span class="input-icon">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 7 9-7"/>
                                </svg>
                            </span>
                            <input type="email" name="email" class="email" placeholder="Informe seu e-mail" required>
                        </div>

                        <!-- SENHA -->
                        <div class="input-group">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    <path d="M12 14v3"/>
                                </svg>
                            </span>
                            <input type="password" name="senha" class="senha" placeholder="Informe sua senha" required>
                        </div>
                        <!-- OPÇÕES -->
                        <div class="form-options">

                            <label class="remember">
                                <input type="checkbox" name="remember"><span>Lembrar-me</span>
                            </label>

                            <a href="forgot-password.php">
                                Esqueceu sua senha?
                            </a>

                        </div>


                        <!-- BOTÃO -->
                        <button type="submit" class="btn-login">Entrar</button>

                        <!-- DIVISOR -->
                        <div class="divider">
                            <span></span>
                            <p>ou</p>
                            <span></span>
                        </div>

                        <!-- CADASTRO 
                        <button class="btn-register" onclick="/cadastro">
                            Cadastre-se
                        </button>-->
                        <a href="/cadastro" class="btn-register">Cadastre-se</a>

                    </form>

                    <?php if (isset($_SESSION['erro'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['erro'] ?>
                        </div>
                        <?php unset($_SESSION['erro']); ?>
                    <?php endif; ?>

                </div>


                <!-- RODAPÉ DO FORMULÁRIO -->
                <div class="security-footer">
                    <span>✓</span>
                    Seus dados estão protegidos conosco.
                </div>

            </section>

        </div>


        <!-- RODAPÉ DA PÁGINA -->
        <footer class="page-footer">
            Lucky ERM v1.0 © 2026 | All rights reserved
        </footer>

    </main>
</body>