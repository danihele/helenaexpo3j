<?php
session_start();

// Verificar se o usuário está logado e é administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Conectar ao banco de dados
include 'config.php';

// Verificar conexão
if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Obter lista de usuários
$usuarios = [];
$query_usuarios = "SELECT id, nome, email, telefone, cidade, estado, tipo_usuario, data_criacao FROM usuarios ORDER BY data_criacao DESC";
$result_usuarios = mysqli_query($conexao, $query_usuarios);
if ($result_usuarios) {
    while ($usuario = mysqli_fetch_assoc($result_usuarios)) {
        $usuarios[] = $usuario;
    }
} else {
    $erro_usuarios = "Erro ao carregar usuários: " . mysqli_error($conexao);
}

// Obter lista de produtos
$produtos = [];
$query_produtos = "SELECT id, nome, descricao, preco, categoria, imagem, data_criacao FROM produtos ORDER BY data_criacao DESC";
$result_produtos = mysqli_query($conexao, $query_produtos);
if ($result_produtos) {
    while ($produto = mysqli_fetch_assoc($result_produtos)) {
        $produtos[] = $produto;
    }
} else {
    $erro_produtos = "Erro ao carregar produtos: " . mysqli_error($conexao);
}

// Processar ações de usuários
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_usuario'])) {
    $usuario_id = intval($_POST['usuario_id']);
    $acao = $_POST['acao'];
    
    if ($acao === 'promover' || $acao === 'rebaixar') {
        $novo_tipo = $acao === 'promover' ? 'administrador' : 'cliente';
        $query = "UPDATE usuarios SET tipo_usuario = '$novo_tipo' WHERE id = $usuario_id";
        if (mysqli_query($conexao, $query)) {
            $mensagem_sucesso = "Usuário atualizado com sucesso!";
            header("Location: admin.php");
            exit();
        } else {
            $mensagem_erro = "Erro ao atualizar usuário: " . mysqli_error($conexao);
        }
    }
}

// Processar ações de produtos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_produto'])) {
    $acao = $_POST['acao'];
    
    if ($acao === 'adicionar' || $acao === 'editar') {
        $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
        $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
        $preco = floatval($_POST['preco']);
        $categoria = mysqli_real_escape_string($conexao, $_POST['categoria']);
        $imagem = mysqli_real_escape_string($conexao, $_POST['imagem']);
        
        if ($acao === 'adicionar') {
            $query = "INSERT INTO produtos (nome, descricao, preco, categoria, imagem) 
                     VALUES ('$nome', '$descricao', $preco, '$categoria', '$imagem')";
        } else {
            $produto_id = intval($_POST['produto_id']);
            $query = "UPDATE produtos SET 
                     nome='$nome', 
                     descricao='$descricao', 
                     preco=$preco, 
                     categoria='$categoria', 
                     imagem='$imagem' 
                     WHERE id=$produto_id";
        }
        
        if (mysqli_query($conexao, $query)) {
            $mensagem_sucesso = "Produto " . ($acao === 'adicionar' ? 'adicionado' : 'atualizado') . " com sucesso!";
            header("Location: admin.php");
            exit();
        } else {
            $mensagem_erro = "Erro ao " . ($acao === 'adicionar' ? 'adicionar' : 'atualizar') . " produto: " . mysqli_error($conexao);
        }
    } elseif ($acao === 'excluir') {
        $produto_id = intval($_POST['produto_id']);
        $query = "DELETE FROM produtos WHERE id=$produto_id";
        if (mysqli_query($conexao, $query)) {
            $mensagem_sucesso = "Produto excluído com sucesso!";
            header("Location: admin.php");
            exit();
        } else {
            $mensagem_erro = "Erro ao excluir produto: " . mysqli_error($conexao);
        }
    }
}

// Obter estatísticas
$total_usuarios = count($usuarios);
$total_admins = 0;
foreach ($usuarios as $usuario) {
    if ($usuario['tipo_usuario'] === 'administrador') {
        $total_admins++;
    }
}
$total_produtos = count($produtos);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Potulski Joias</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #fed7dd;
            --accent-color: #d4af37;
            --light-bg: #f8f9fa;
            --text-dark: #2c3e50;
            --text-light: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7f9;
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        .admin-header {
            background: linear-gradient(to right, var(--primary-color), #1a2532);
            color: var(--text-light);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-header h1 {
            font-size: 1.8rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--secondary-color);
        }

        .logout-btn {
            background-color: var(--secondary-color);
            color: var(--primary-color);
            padding: 8px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #f8c0c9;
            transform: translateY(-2px);
        }

        .admin-container {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .admin-sidebar {
            width: 250px;
            background: linear-gradient(to bottom, var(--primary-color), #1a2532);
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
        }

        .admin-sidebar .brand {
            padding: 0 20px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .admin-sidebar .brand h2 {
            font-size: 1.5rem;
            color: var(--secondary-color);
        }

        .admin-sidebar ul {
            list-style: none;
        }

        .admin-sidebar ul li {
            margin-bottom: 5px;
        }

        .admin-sidebar ul li a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .admin-sidebar ul li a:hover {
            background-color: rgba(254, 215, 221, 0.1);
            padding-left: 25px;
        }

        .admin-sidebar ul li a.active {
            background-color: rgba(254, 215, 221, 0.2);
            box-shadow: inset 3px 0 0 var(--secondary-color);
        }

        .admin-sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .admin-content {
            flex: 1;
            padding: 30px;
            background: var(--light-bg);
        }

        .page-title {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 5px;
            color: var(--primary-color);
        }

        .stat-card p {
            color: #666;
        }

        .content-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .content-section h2 {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        table th {
            background-color: rgba(44, 62, 80, 0.1);
            color: var(--primary-color);
            font-weight: 600;
        }

        table tr:hover {
            background-color: rgba(254, 215, 221, 0.1);
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-admin {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .badge-cliente {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 0.8rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-success {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .alert-error {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .action-form {
            display: inline;
            margin-right: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            border-radius: 10px;
            position: relative;
        }

        .modal-content h2 {
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        .close {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--primary-color);
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        @media (max-width: 992px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                position: static;
                height: auto;
            }
            
            .stats-cards {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <h1>Painel Administrativo - Potulski Joias</h1>
        <div class="user-info">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['usuario_nome']) ?>&background=2c3e50&color=fff" alt="Usuário">
            <span><?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
            <a href="logout.php" class="logout-btn">Sair</a>
        </div>
    </header>

    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="brand">
                <h2>Potulski Admin</h2>
            </div>
            <ul>
                <li><a href="#usuarios" class="active"><i class="fas fa-users"></i> Usuários</a></li>
                <li><a href="#produtos"><i class="fas fa-box"></i> Produtos</a></li>
                <li><a href="#"><i class="fas fa-shopping-cart"></i> Pedidos</a></li>
                <li><a href="#"><i class="fas fa-cog"></i> Configurações</a></li>
            </ul>
        </aside>

        <!-- Conteúdo Principal -->
        <main class="admin-content">
            <!-- Mensagens de Sucesso/Erro -->
            <?php if (isset($mensagem_sucesso)): ?>
                <div class="alert alert-success"><?= $mensagem_sucesso ?></div>
            <?php endif; ?>
            
            <?php if (isset($mensagem_erro)): ?>
                <div class="alert alert-error"><?= $mensagem_erro ?></div>
            <?php endif; ?>

            <!-- Cartões de Estatísticas -->
            <div class="stats-cards">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?= $total_usuarios ?></h3>
                    <p>Total de Usuários</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-crown"></i>
                    <h3><?= $total_admins ?></h3>
                    <p>Administradores</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-user"></i>
                    <h3><?= $total_usuarios - $total_admins ?></h3>
                    <p>Clientes</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-box"></i>
                    <h3><?= $total_produtos ?></h3>
                    <p>Produtos</p>
                </div>
            </div>

            <!-- Seção de Usuários -->
            <div class="content-section" id="usuarios">
                <h2 class="page-title">
                    Gerenciamento de Usuários
                </h2>
                
                <?php if (isset($erro_usuarios)): ?>
                    <div class="alert alert-error"><?= $erro_usuarios ?></div>
                <?php elseif (empty($usuarios)): ?>
                    <p>Nenhum usuário cadastrado.</p>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Cidade/Estado</th>
                            <th>Tipo</th>
                            <th>Data de Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= $usuario['id'] ?></td>
                            <td><?= htmlspecialchars($usuario['nome']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td><?= $usuario['telefone'] ?? 'N/A' ?></td>
                            <td><?= $usuario['cidade'] ?? 'N/A' ?>/<?= $usuario['estado'] ?? 'N/A' ?></td>
                            <td>
                                <span class="badge <?= $usuario['tipo_usuario'] === 'administrador' ? 'badge-admin' : 'badge-cliente' ?>">
                                    <?= $usuario['tipo_usuario'] === 'administrador' ? 'Administrador' : 'Cliente' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($usuario['data_criacao'])) ?></td>
                            <td>
                                <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                                    <?php if ($usuario['tipo_usuario'] === 'cliente'): ?>
                                        <form class="action-form" method="POST">
                                            <input type="hidden" name="usuario_id" value="<?= $usuario['id'] ?>">
                                            <input type="hidden" name="acao" value="promover">
                                            <button type="submit" name="acao_usuario" class="btn btn-primary btn-sm">Promover a Admin</button>
                                        </form>
                                    <?php else: ?>
                                        <form class="action-form" method="POST">
                                            <input type="hidden" name="usuario_id" value="<?= $usuario['id'] ?>">
                                            <input type="hidden" name="acao" value="rebaixar">
                                            <button type="submit" name="acao_usuario" class="btn btn-danger btn-sm">Rebaixar a Cliente</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span>Você</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <!-- Seção de Produtos -->
            <div class="content-section" id="produtos">
                <h2 class="page-title">
                    Gerenciamento de Produtos
                    <button class="btn btn-success" onclick="openModal('modal-add-produto')">Adicionar Produto</button>
                </h2>
                
                <?php if (isset($erro_produtos)): ?>
                    <div class="alert alert-error"><?= $erro_produtos ?></div>
                <?php elseif (empty($produtos)): ?>
                    <p>Nenhum produto cadastrado.</p>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagem</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Data de Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                        <tr>
                            <td><?= $produto['id'] ?></td>
                            <td><img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>" style="width: 50px; height: 50px; object-fit: cover;"></td>
                            <td><?= htmlspecialchars($produto['nome']) ?></td>
                            <td><?= htmlspecialchars($produto['categoria']) ?></td>
                            <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                            <td><?= date('d/m/Y', strtotime($produto['data_criacao'])) ?></td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick="openEditModal(<?= $produto['id'] ?>, '<?= addslashes($produto['nome']) ?>', '<?= addslashes($produto['descricao']) ?>', '<?= $produto['preco'] ?>', '<?= addslashes($produto['categoria']) ?>', '<?= addslashes($produto['imagem']) ?>')">Editar</button>
                                <form class="action-form" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                    <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                                    <input type="hidden" name="acao" value="excluir">
                                    <button type="submit" name="acao_produto" class="btn btn-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal Adicionar Produto -->
    <div id="modal-add-produto" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('modal-add-produto')">&times;</span>
            <h2>Adicionar Produto</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="adicionar">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" id="nome" required>
                </div>
                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" id="descricao"></textarea>
                </div>
                <div class="form-group">
                    <label for="preco">Preço</label>
                    <input type="number" name="preco" id="preco" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="categoria">Categoria</label>
                    <select name="categoria" id="categoria" required>
                        <option value="Anéis">Anéis</option>
                        <option value="Brincos">Brincos</option>
                        <option value="Colares">Colares</option>
                        <option value="Pulseiras">Pulseiras</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="imagem">URL da Imagem</label>
                    <input type="text" name="imagem" id="imagem" required>
                </div>
                <button type="submit" name="acao_produto" class="btn btn-success">Adicionar Produto</button>
            </form>
        </div>
    </div>

    <!-- Modal Editar Produto -->
    <div id="modal-edit-produto" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('modal-edit-produto')">&times;</span>
            <h2>Editar Produto</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="editar">
                <input type="hidden" name="produto_id" id="edit-produto-id">
                <div class="form-group">
                    <label for="edit-nome">Nome</label>
                    <input type="text" name="nome" id="edit-nome" required>
                </div>
                <div class="form-group">
                    <label for="edit-descricao">Descrição</label>
                    <textarea name="descricao" id="edit-descricao"></textarea>
                </div>
                <div class="form-group">
                    <label for="edit-preco">Preço</label>
                    <input type="number" name="preco" id="edit-preco" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="edit-categoria">Categoria</label>
                    <select name="categoria" id="edit-categoria" required>
                        <option value="Anéis">Anéis</option>
                        <option value="Brincos">Brincos</option>
                        <option value="Colares">Colares</option>
                        <option value="Pulseiras">Pulseiras</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit-imagem">URL da Imagem</label>
                    <input type="text" name="imagem" id="edit-imagem" required>
                </div>
                <button type="submit" name="acao_produto" class="btn btn-success">Salvar Alterações</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function openEditModal(id, nome, descricao, preco, categoria, imagem) {
            document.getElementById('edit-produto-id').value = id;
            document.getElementById('edit-nome').value = nome;
            document.getElementById('edit-descricao').value = descricao;
            document.getElementById('edit-preco').value = preco;
            document.getElementById('edit-categoria').value = categoria;
            document.getElementById('edit-imagem').value = imagem;
            openModal('modal-edit-produto');
        }

        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                closeModal(event.target.id);
            }
        }

        // Alternar seção ativa no sidebar
        document.querySelectorAll('.admin-sidebar a').forEach(link => {
            link.addEventListener('click', function(e) {
                document.querySelectorAll('.admin-sidebar a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>