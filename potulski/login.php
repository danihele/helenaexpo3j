<?php
session_start();
// Se houver mensagem de erro na sessão, exibe e remove
$erro = '';
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}

// Verificar se há mensagem de sucesso (após cadastro)
$sucesso = '';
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
    <title>Login - Potulski Joias</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos baseados no login.css, mas com melhorias significativas */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #fed7dd;
            --accent-color: #d4af37;
            --text-dark: #2c3e50;
            --text-light: #ffffff;
        }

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

        #menu a:hover {
            background-color: rgba(254, 215, 221, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        #atual {
            background-color: rgba(254, 215, 221, 0.3);
            box-shadow: 0 0 10px rgba(254, 215, 221, 0.5);
        }

        /* Seção de Login - Design Aprimorado */
        #login {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 150px 20px 40px 20px;
        }

        .login-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            background: linear-gradient(145deg, #ffffff, #f8f8f8);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            animation: fadeInUp 0.8s ease-out;
        }

        .login-image {
            flex: 1;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1515562141207-7a88fb7ad3e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') no-repeat center;
            background-size: cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
            text-align: center;
        }

        .login-image h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .login-image p {
            font-size: 1.1rem;
            max-width: 300px;
        }

        .login-form {
            flex: 1;
            padding: 40px;
            position: relative;
        }

        .login-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
        }

        .login-form h2 {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-align: center;
            position: relative;
        }

        .login-form h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }

        .login-form p {
            text-align: center;
            margin-bottom: 25px;
            color: #5c3c3c;
            font-size: 1.1rem;
        }

        /* Estilos do Formulário Melhorados */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .form-group input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-repeat: no-repeat;
            background-position: 15px center;
        }

        input[type="email"] {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="%232c3e50" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>');
        }

        input[type="password"] {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="%232c3e50" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>');
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
            outline: none;
        }

        .btn-submit {
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            color: white;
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
            background: linear-gradient(to right, var(--accent-color), var(--primary-color));
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* Links e Mensagens */
        .extra-links {
            text-align: center;
            margin-top: 20px;
            color: #5c3c3c;
        }

        .extra-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 10px;
        }

        .extra-links a:hover {
            text-decoration: underline;
            color: var(--accent-color);
        }

        #voltar {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        #voltar:hover {
            color: var(--accent-color);
            text-decoration: underline;
        }

        .mensagem {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 16px;
            font-weight: 500;
        }

        .erro {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }

        .sucesso {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        /* Footer */
        footer {
            margin-top: auto;
            padding: 30px;
            background: linear-gradient(to right, var(--primary-color), #000000);
            color: #fff;
            text-align: center;
            font-size: 1rem;
        }

        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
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
            
            .login-container {
                flex-direction: column;
                max-width: 90%;
            }
            
            .login-image {
                display: none;
            }
            
            .login-form {
                padding: 30px 20px;
            }
        }

        /* Decorações extras */
        .social-login {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .social-btn.facebook {
            background-color: #3b5998;
        }

        .social-btn.google {
            background-color: #db4437;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <header>
        <a href="index.html"><h1>Potulski Joias</h1></a>
    </header>

    <div id="menu">
        <a href="home.php">Início</a>
        <a href="produtos.php">Produtos</a>
        <a href="marcas.php">Marcas</a>
        <a href="login.php" id="atual">Login</a>
        <a href="carrinho.php">Carrinho</a>
    </div>

    <section id="login">
        <div class="login-container">
            <div class="login-image">
                <h2>Bem-vindo de volta</h2>
                <p>Entre em sua conta para acessar ofertas exclusivas e gerenciar seus pedidos.</p>
            </div>
            
            <div class="login-form">
                <h2>Login</h2>
                <p>Entre com sua conta para acessar os recursos exclusivos.</p>

                <?php if (!empty($erro)): ?>
                    <div class="mensagem erro"><?php echo htmlspecialchars($erro); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($sucesso)): ?>
                    <div class="mensagem sucesso"><?php echo htmlspecialchars($sucesso); ?></div>
                <?php endif; ?>
                
                <form action="login_process.php" method="POST">
                    <div class="form-group">
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" placeholder="Digite seu e-mail" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Senha:</label>
                        <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
                    </div>

                    <button type="submit" class="btn-submit">Entrar</button>

                    <div class="extra-links">
                        <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
                        <a href="#" class="forgot-password">Esqueceu sua senha?</a>
                    </div>
                </form>
                
                <div class="social-login">
                    <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn google"><i class="fab fa-google"></i></a>
                </div>
                
                <a href="home.php" id="voltar">Voltar ao início</a>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Potulski Joias. Todos os direitos reservados.</p>
    </footer>
</body>
</html>