
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lucky ERP | Criar conta</title>
    <link rel="stylesheet" href="/assets/css/cadastro.css">
</head>

<body>

    <main class="register-container">

        <section class="register-card">

            <!-- LOGO -->
            <div class="brand">
                <div class="brand-icon">🛒</div>

                <div class="brand-name">
                    <h1>Lucky ERP</h1>
                </div>
            </div>


            <!-- CABEÇALHO -->
            <header class="register-header">

                <h2>Crie sua conta!</h2>

                <p>
                    Preencha os dados abaixo para começar.
                </p>

            </header>


            <!-- FORMULÁRIO -->
            <form action="/cadastro" method="POST">

                <!-- NOME -->
                <div class="form-group">
                    <label for="nome">Nome completo</label>
                    <input type="text" id="nome" name="nome" placeholder="Informe seu nome completo" autocomplete="name" required>
                </div>
                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="Informe seu e-mail" autocomplete="email" required >
                </div>
                <!-- DATA DE NASCIMENTO -->
                <div class="form-group">
                    <label for="data_nascimento">
                        Data de nascimento
                    </label>
                    <input type="date" id="data_nascimento" name="data_nascimento" autocomplete="bday" required >
                </div>
                <!-- SENHA -->
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Crie uma senha" autocomplete="new-password" minlength="8" required>
                </div>
                <!-- CONFIRMAR SENHA -->
                <div class="form-group">
                    <label for="confirmar_senha">
                        Confirmar senha
                    </label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Digite sua senha novamente" autocomplete="new-password" minlength="8" required>
                </div>

                <!-- TERMOS -->
                <div class="terms">
                    <label>
                        <input type="checkbox" name="termos" value="1" required>
                        <span>
                            Li e aceito os termos de uso e a política de privacidade.
                        </span>
                    </label>
                </div>


                <!-- BOTÃO -->
                <button type="submit" class="btn-register">
                    Criar minha conta
                </button>
            </form>

        </section>


        <!-- RODAPÉ -->
        <footer class="register-footer">

            <strong>Lucky ERP</strong>

            <span>•</span>

            Gestão inteligente, resultados reais.

        </footer>

    </main>

</body>

</html>
