<?php
// Iniciar a sessão no início do arquivo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$erro = '';
$sucesso = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $telefone = mysqli_real_escape_string($conexao, $_POST['telefone']);
    $senha = $_POST['password'];
    $confirmar_senha = $_POST['confirm-password'];
    
    // Validações
    if (empty($nome) || empty($email) || empty($telefone) || empty($senha) || empty($confirmar_senha)) {
        $_SESSION['erro'] = "Todos os campos são obrigatórios.";
    } elseif ($senha !== $confirmar_senha) {
        $_SESSION['erro'] = "As senhas não coincidem.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['erro'] = "Formato de e-mail inválido.";
    } else {
        // Verificar se email já existe
        $verifica_email = "SELECT * FROM usuarios WHERE email = '$email'";
        $result = mysqli_query($conexao, $verifica_email);
        
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['erro'] = "Este e-mail já está cadastrado.";
        } else {
            // Criptografar senha
            $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);
            
            // Inserir no banco
            $query = "INSERT INTO usuarios (nome, email, telefone, senha) 
                     VALUES ('$nome', '$email', '$telefone', '$senha_criptografada')";
            
            if (mysqli_query($conexao, $query)) {
                $_SESSION['sucesso'] = "Cadastro realizado com sucesso! Faça login.";
                // Limpar formulário
                $_POST = array();
            } else {
                $_SESSION['erro'] = "Erro ao cadastrar: " . mysqli_error($conexao);
            }
        }
    }
    
    // Redirecionar de volta para a página de cadastro
    header("Location: cadastro.php");
    exit();
}
?>