<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potulski Joias</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fed7dd;
            background-image: url(fundo.jpg);
            background-position: center;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            box-shadow: inset 0 0 10px rgba(5, 5, 5, 0.1);
        }

        header {
            background-color: rgba(248, 233, 233, 0.95);
            padding: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            text-align: center;
        }

        #menu {
            background-color: rgba(41, 40, 40, 0.903);
            color: rgb(247, 250, 253);
            width: 42%;
            margin: 20px auto;
            padding: 15px;
            border-radius: 25px;
            position: fixed;
            left: 50%;
            transform: translateX(-50%);
        }

        #menu a {
            color: aliceblue;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 25px;
            transition: 0.3s;
            font-weight: bold;
            font-size: 20px;
        }

        #menu a:hover {
            text-shadow: 0 0 5px #faf4f6;
            color: #faf6f7;
        }

        .banner {
            background: url(img-home.avif) no-repeat center;
            background-size: cover;
            text-align: center;
            padding: 100px 20px;
            color: #000000;
        }

        .banner h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .banner p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .button {
            background-color: #000;
            color: #fed4db;
            padding: 15px 30px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .button:hover {
            background-color: #000000;
        }

        #produtos {
            padding: 50px 20px;
            text-align: center;
        }

        #produtos h2 {
            font-size: 36px;
            color: #fff;
            margin-bottom: 40px;
        }

        .produto-grade {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 35px;
            margin: 45px auto;
            max-width: 1200px;
        }

        .produto {
            background-color: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            max-width: 300px;
            text-align: center;
        }

        .produto img {
            width: 100%;
            border-radius: 10px;
        }

        .produto h3 {
            font-size: 24px;
            margin: 15px 0;
        }

        .produto p {
            font-size: 18px;
            color: #000000;
        }

        footer {
            margin-top: 50px;
            padding: 20px;
            background-color: #333;
            color: #fff;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h1>Potulski Joias</h1>
    </header>

    <div id="menu">
        <a href="home.html">Início</a> 
        <a href="produtos.php">Produtos</a>
        <a href="marcas.php">Marcas</a>
        <a href="login.php">Login</a>
        <a href="carrinho.php">Carrinho</a>
    </div>

    <section class="banner">
        <h1>Nova Coleção Primavera</h1>
        <p><b>Descubra a beleza das nossas peças exclusivas.</b></p>
        <a href="#produtos" class="button">Comprar Agora</a>
    </section>

    <section id="produtos">
        <h2>Anéis</h2>
        <div class="produto-grade">
            <div class="produto">
                <img src="imagens/anel-envelhecido.webp" alt="Anel Envelhecido de Prata">
                <h3>Anel de Ouro</h3>
                <p>R$ 1.500,00</p>
                <a href="produtos.php" class="button">Ver Mais</a>
            </div>
            <div class="produto">
                <img src="imagens/anel-pedra-rosa.jpg" alt="Anel com Safira Rosa">
                <h3>Anel com Safira Rosa</h3>
                <p>R$ 200,00</p>
                <a href="produtos.php" class="button">Ver Mais</a>
            </div>
            <div class="produto">
                <img src="imagens/anel-de-prata-ametista.jpg" alt="Anel com Ametista">
                <h3>Anel Prata com Ametista</h3>
                <p>R$ 5.000,00</p>
                <a href="produtos.php" class="button">Ver Mais</a>
            </div>
            <div class="produto">
                <img src="imagens/pulseira-ouro.png" alt="Pulseira de Ouro">
                <h3>Pulseira de Ouro</h3>
                <p>R$ 800,00</p>
                <a href="produtos.php" class="button">Ver Mais</a>
            </div>
            <div class="produto">
                <img src="imagens/brinco-roxo.png" alt="Brincos com Safira Rosa">
                <h3>Brincos com Safira Rosa</h3>
                <p>R$ 6.300,00</p>
                <a href="produtos.php" class="button">Ver Mais</a>
            </div>
            <div class="produto">
                <img src="imagens/Anel Solitário de Diamante.jpg" alt="Anel Solitário de Diamante">
                <h3>Anel Solitário de Diamante</h3>
                <p>R$ 11.900,00</p>
                <a href="#" class="button">Ver Mais</a>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Potulski Joias. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
