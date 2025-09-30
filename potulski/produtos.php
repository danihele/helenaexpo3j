   <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Produtos - Potulski Joias</title>
    <link rel="stylesheet" href="style.css"> 
</head>
</head>
<body>
    <header>
        <h1>Potulski Joias</h1></a>
    </header>
   
    <!-- Menu de navegação -->
    <div id="menu">
        <a href="home.php">Início</a>
        <a href="produtos.php">Produtos</a>
        <a href="marcas.php">Marcas</a>
        <a href="login.php">Login</a>
        <a href="carrinho.php">Carrinho</a>
    </div>

    
    <section class="banner">
        <h1>Bem-vindo à nossa loja!</h1>
        <p>Confira os produtos exclusivos da nossa coleção.</p>
    </section>

    <!-- Seção de produtos -->
    <section id="produtos">
        <h2>Produtos em Destaque</h2>

        <div class="produto-grade">
            <!-- Produto 1 -->
         <div class="produto">
        <img src="imagens/pulseira-ouro.png" alt="Anel de Ouro rose">
         <h3>Anel de Ouro</h3>
        <p>R$ 1.500,00</p>
        <a href="carrinho.php?action=add&nome=Anel%20de%20Ouro&preco=1500&imagem=imagens/anel-coracao.jpg.png" 
       class="button">
        Adicionar ao carrinho
    </a>
</div>

<!-- Produto 2 -->
<div class="produto">
    <img src="imagens/brinco-borboleta.png" alt="Brinco de borboleta">
    <h3>Par de brincos de borboleta</h3>
    <p>R$ 200,00</p>
    <a href="carrinho.php?action=add&nome=Anel%20de%20Prata&preco=200&imagem=imagens/brinco-borboleta.jpg.png" class="button">
        Adicionar ao carrinho
    </a>
</div>

<!-- Produto 3 -->
<div class="produto">
    <img src="imagens/colar-de-flor2.png" alt="Colar de ouro rose">
    <h3>Colar em ouro rosé</h3>
    <p>R$ 5.000,00</p>
    <a href="carrinho.php?action=add&nome=Anel%20de%20Ouro%20Amarelo&preco=5000&imagem=imagens/colar-de-flor2.jpg.png" class="button">
        Adicionar ao carrinho
    </a>
</div>

<!-- Produto 4 -->
<div class="produto">
    <img src="imagens/pulseira-brilhante.png" alt="Pulseira de Ouro Branco">
    <h3>Anel de Ouro Branco</h3>
    <p>R$ 3.200,00</p>
    <a href="carrinho.php?action=add&nome=Anel%20de%20Ouro%20Branco&preco=3200&imagem=imagens/pulseira-brilhante.jpg.png" class="button">
        Adicionar ao carrinho
    </a>
</div>

<!-- Produto 5 -->
<div class="produto">
    <img src="imagens/anelvintage.jpg" alt="Anel Vintage com Ametista">

    <h3>Anel Ametista</h3>
    <p>R$ 800,00</p>
    <a href="carrinho.php?action=add&nome=Anel%20de%20Prata%20com%20Ametista&preco=800&imagem=imagens/anel-vintage.jpg.png" class="button">
        Adicionar ao carrinho
    </a>
</div>

<!-- Produto 6 -->
<div class="produto">
    <img src="imagens/anel-coracao.jpg" alt="Colar de Flor">
    <h3>Anel Solitário</h3>
    <p>R$ 11.900,00</p>
    <a href="carrinho.php?action=add&nome=Anel%20Solit%C3%A1rio&preco=11900&imagem=imagens/colar-de-flor.jpg.png" class="button">
        Adicionar ao carrinho
    </a>
</div>

          
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Potulski Joias. Todos os direitos reservados.</p>
    </footer>

</body>
</html>
