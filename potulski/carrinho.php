<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho Potulski Joias</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f8f8;
        }
        .product-img {
            width: 80px;
            height: auto;
            border-radius: 4px;
        }
        .quantity-input {
            width: 50px;
            text-align: center;
            padding: 5px;
        }
        .remove-btn {
            background-color: #ff4444;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .remove-btn:hover {
            background-color: #cc0000;
        }
        .total {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }
        .btn-continue {
            background-color: #6c757d;
            color: white;
        }
        .btn-update {
            background-color: #007bff;
            color: white;
        }
        .btn-clear {
            background-color: #dc3545;
            color: white;
        }
        .btn-checkout {
            background-color: #28a745;
            color: white;
        }
        .empty-cart {
            text-align: center;
            padding: 40px;
            font-size: 1.2em;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Seu Carrinho de Compras</h1>
        <div id="cart-content">
            <!-- O conteúdo do carrinho será carregado aqui via JavaScript -->
        </div>
    </div>

    <script>
        function loadCart() {
            const cartContent = document.getElementById('cart-content');
            let cart = JSON.parse(localStorage.getItem('cart')) || [];

            if (cart.length === 0) {
                cartContent.innerHTML = `
                    <div class="empty-cart">
                        <p>Seu carrinho está vazio.</p>
                        <a href="produtos.php" class="btn btn-continue">Continuar Comprando</a>
                    </div>
                `;
                return;
            }

            let total = 0;
            cart.forEach(item => {
                total += item.preco * (item.quantidade || 1);
            });

            let html = `
                <form id="cart-form">
                    <table>
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Preço</th>
                                <th>Quantidade</th>
                                <th>Subtotal</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            cart.forEach((item, index) => {
                html += `
                    <tr>
                        <td>
                            <img src="${item.imagem}" alt="${item.nome}" class="product-img">
                            ${item.nome}
                        </td>
                        <td>R$ ${item.preco.toFixed(2).replace('.', ',')}</td>
                        <td>
                            <input type="number" name="quantidade" value="${item.quantidade || 1}" min="1" 
                                   class="quantity-input" data-index="${index}">
                        </td>
                        <td>R$ ${(item.preco * (item.quantidade || 1)).toFixed(2).replace('.', ',')}</td>
                        <td>
                            <button type="button" class="remove-btn" data-index="${index}">Remover</button>
                        </td>
                    </tr>
                `;
            });

            html += `
                        </tbody>
                    </table>
                    
                    <div class="total">
                        Total: R$ ${total.toFixed(2).replace('.', ',')}
                    </div>
                    
                    <div class="actions">
                        <a href="produtos.php" class="btn btn-continue">Continuar Comprando</a>
                        <div>
                            <button type="button" id="update-cart" class="btn btn-update">Atualizar Carrinho</button>
                            <button type="button" id="clear-cart" class="btn btn-clear">Limpar Carrinho</button>
                            <button type="button" id="checkout" class="btn btn-checkout">Finalizar Compra</button>
                        </div>
                    </div>
                </form>
            `;

            cartContent.innerHTML = html;

            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    cart.splice(index, 1);
                    localStorage.setItem('cart', JSON.stringify(cart));
                    loadCart();
                });
            });

            document.getElementById('update-cart').addEventListener('click', function() {
                document.querySelectorAll('.quantity-input').forEach(input => {
                    const index = parseInt(input.getAttribute('data-index'));
                    const quantity = parseInt(input.value);
                    if (quantity > 0) {
                        cart[index].quantidade = quantity;
                    } else {
                        cart.splice(index, 1);
                    }
                });
                localStorage.setItem('cart', JSON.stringify(cart));
                loadCart();
            });

            document.getElementById('clear-cart').addEventListener('click', function() {
                localStorage.removeItem('cart');
                loadCart();
            });
        }

        function processUrlParams() {
            const params = new URLSearchParams(window.location.search);
            if (params.has('action') && params.get('action') === 'add') {
                const nome = params.get('nome');
                const preco = parseFloat(params.get('preco'));
                const imagem = params.get('imagem');

                if (nome && preco && imagem) {
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];

                    const existingItem = cart.find(item => item.nome === nome);
                    if (existingItem) {
                        existingItem.quantidade = (existingItem.quantidade || 1) + 1;
                    } else {
                        cart.push({
                            nome: nome,
                            preco: preco,
                            imagem: imagem,
                            quantidade: 1
                        });
                    }

                    localStorage.setItem('cart', JSON.stringify(cart));

                    window.history.replaceState({}, document.title, window.location.pathname);
                }
            }
        }

        processUrlParams();
        loadCart();




    </script>
</body>
</html>
