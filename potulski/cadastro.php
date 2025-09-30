<?php
// Iniciar a sessão no início do arquivo, antes de qualquer saída HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';
// Verificar se há mensagens de erro ou sucesso na sessão
$erro = '';
$sucesso = '';
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}
if (isset($_SESSION['sucesso'])) {
    $sucesso = $_SESSION['sucesso'];
    unset($_SESSION['sucesso']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Potulski Joias</title>
    <style>
        /* Estilos baseados no style.css fornecido */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fed7dd 0%, #f8c0c9 100%);
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            line-height: 1.6;
            overflow-x: hidden;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: linear-gradient(to right, rgba(248, 233, 233, 0.98), rgba(248, 233, 233, 0.95));
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            text-align: center;
            backdrop-filter: blur(5px);
        }

        header h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }

        header a {
            text-decoration: none;
            color: inherit;
        }

        #menu {
            background: linear-gradient(to right, rgba(41, 40, 40, 0.95), rgba(60, 59, 59, 0.95));
            color: rgb(247, 250, 253);
            width: 70%;
            max-width: 800px;
            margin: 20px auto;
            padding: 15px;
            border-radius: 50px;
            position: sticky;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            z-index: 999;
            backdrop-filter: blur(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        #menu a {
            color: aliceblue;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: bold;
            font-size: 18px;
            position: relative;
            overflow: hidden;
        }

        #menu a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.5s ease;
        }

        #menu a:hover::before {
            left: 100%;
        }

        #menu a:hover {
            background-color: rgba(254, 215, 221, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        #atual {
            background-color: rgba(254, 215, 221, 0.3);
            box-shadow: 0 0 10px rgba(254, 215, 221, 0.5);
        }

        /* Estilos para a seção de cadastro */
        #cadastro {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            margin: 40px 0;
        }

        .login-section {
            background: linear-gradient(145deg, #ffffff, #f8f8f8);
            padding: 40px;
            border-radius: 15px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            animation: fadeIn 1s ease;
        }

        .login-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #000000, #2c3e50);
        }

        .login-section h2 {
            font-size: 2.2rem;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
        }

        .login-section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, #000000, #2c3e50);
            border-radius: 2px;
        }

        .login-section p {
            text-align: center;
            margin-bottom: 25px;
            color: #5c3c3c;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
            outline: none;
        }

        .form-group .error {
            color: #e53e3e;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }

        .form-group.invalid input {
            border-color: #e53e3e;
        }

        .form-group.invalid .error {
            display: block;
        }

        .btn-submit {
            background: linear-gradient(to right, #000000, #2c3e50);
            color: #fed4db;
            padding: 16px;
            width: 100%;
            border: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: linear-gradient(to right, #2c3e50, #000000);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #5c3c3c;
        }

        .login-link a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: #000000;
        }

        #voltar {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        #voltar:hover {
            color: #000000;
            text-decoration: underline;
        }

        /* Mensagens */
        .mensagem {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            text-align: center;
            font-size: 16px;
            font-weight: 500;
        }

        .erro {
            background-color: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }

        .sucesso {
            background-color: #c6f6d5;
            color: #2f855a;
            border: 1px solid #9ae6b4;
        }

        footer {
            margin-top: auto;
            padding: 30px;
            background: linear-gradient(to right, #2c3e50, #000000);
            color: #fff;
            text-align: center;
            font-size: 1rem;
        }

        /* Animações */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsividade */
        @media (max-width: 768px) {
            #menu {
                width: 90%;
                padding: 10px;
                top: 70px;
            }
            
            #menu a {
                padding: 10px 15px;
                font-size: 16px;
                margin: 5px;
            }
            
            .login-section {
                padding: 30px 20px;
                margin: 20px;
            }
            
            .login-section h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <?php
    // Iniciar a sessão no início do arquivo, antes de qualquer saída HTML
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    include 'config.php';
    
    // Verificar se há mensagens de erro ou sucesso na sessão
    $erro = '';
    $sucesso = '';
    
    if (isset($_SESSION['erro'])) {
        $erro = $_SESSION['erro'];
        unset($_SESSION['erro']);
    }
    
    if (isset($_SESSION['sucesso'])) {
        $sucesso = $_SESSION['sucesso'];
        unset($_SESSION['sucesso']);
    }
    ?>

    <!-- Header -->
    <header>
        <a href="index.html"><h1>Potulski Joias</h1></a>
    </header>

    <!-- Menu -->
    <div id="menu">
        <a href="home.php">Início</a>
        <a href="produtos.php">Produtos</a>
        <a href="marcas.php">Marcas</a>
        <a href="cadastro.php" id="atual">Cadastro</a>
        <a href="carrinho.php">Carrinho</a>
    </div>

    <!-- Cadastro -->
    <section id="cadastro">
        <div class="login-section">
            <h2>Cadastro</h2>
            <p>Crie sua conta para acessar ofertas exclusivas.</p>

            <?php if (!empty($erro)): ?>
                <div class="mensagem erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($sucesso)): ?>
                <div class="mensagem sucesso"><?php echo htmlspecialchars($sucesso); ?></div>
            <?php endif; ?>

            <form id="cadastroForm" action="cadastro_process.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome completo:</label>
                    <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" 
                           value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>" required>
                    <div class="error">Por favor, insira seu nome completo</div>
                </div>

                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" placeholder="Digite seu e-mail" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    <div class="error">Por favor, insira um e-mail válido</div>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" placeholder="(xx) xxxxx-xxxx" 
                           value="<?php echo isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : ''; ?>" required>
                    <div class="error">Por favor, insira um telefone válido</div>
                </div>

                <div class="form-group">
                    <label for="password">Senha:</label>
                    <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
                    <div class="error">A senha deve ter pelo menos 6 caracteres</div>
                </div>

                <div class="form-group">
                    <label for="confirm-password">Confirmar Senha:</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirme sua senha" required>
                    <div class="error">As senhas não coincidem</div>
                </div>

                <button type="submit" class="btn-submit">Cadastrar</button>

                <div class="login-link">
                    <p>Já tem uma conta? <a href="login.php">Entrar</a></p>
                </div>
            </form>
            <a href="home.php" id="voltar">Voltar ao início</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Potulski Joias. Todos os direitos reservados.</p>
    </footer>

    <script>
        // Validação do formulário no lado do cliente
        document.getElementById('cadastroForm').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validar nome
            const nome = document.getElementById('nome');
            if (nome.value.trim() === '') {
                markInvalid(nome, 'Por favor, insira seu nome completo');
                isValid = false;
            } else {
                markValid(nome);
            }
            
            // Validar email
            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                markInvalid(email, 'Por favor, insira um e-mail válido');
                isValid = false;
            } else {
                markValid(email);
            }
            
            // Validar telefone
            const telefone = document.getElementById('telefone');
            if (telefone.value.trim() === '') {
                markInvalid(telefone, 'Por favor, insira um telefone válido');
                isValid = false;
            } else {
                markValid(telefone);
            }
            
            // Validar senha
            const password = document.getElementById('password');
            if (password.value.length < 6) {
                markInvalid(password, 'A senha deve ter pelo menos 6 caracteres');
                isValid = false;
            } else {
                markValid(password);
            }
            
            // Validar confirmação de senha
            const confirmPassword = document.getElementById('confirm-password');
            if (password.value !== confirmPassword.value) {
                markInvalid(confirmPassword, 'As senhas não coincidem');
                isValid = false;
            } else {
                markValid(confirmPassword);
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
        
        function markInvalid(input, message) {
            const formGroup = input.parentElement;
            formGroup.classList.add('invalid');
            const errorElement = formGroup.querySelector('.error');
            errorElement.textContent = message;
        }
        
        function markValid(input) {
            const formGroup = input.parentElement;
            formGroup.classList.remove('invalid');
        }
        
        // Formatação do telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 11) {
                value = value.slice(0, 11);
            }
            
            if (value.length > 0) {
                value = '(' + value;
                
                if (value.length > 3) {
                    value = value.slice(0, 3) + ') ' + value.slice(3);
                }
                
                if (value.length > 10) {
                    value = value.slice(0, 10) + '-' + value.slice(10);
                }
            }
            
            e.target.value = value;
        });
    </script>
</body>
</html>