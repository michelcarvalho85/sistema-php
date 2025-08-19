<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT id, senha, primeiro_login FROM usuarios WHERE usuario = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if ($user['senha'] === md5($senha)) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario'] = $usuario;

            if ($user['primeiro_login'] == 1) {
                header('Location: alterar_senha.php');
                exit;
            } else {
                header('Location: dashboard.php');
                exit;
            }
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login - Hospital Pacini</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: url('/sistema/images/fundo.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    flex-direction: column; /* Adiciona a direção em coluna */
}

.login-box {
    background: #ffffffee;
    padding: 40px 30px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 300px;
    text-align: center;
}

.login-box img {
    width: 100px; /* Ajuste o tamanho conforme necessário */
    margin-bottom: 20px;
}

input[type="text"], input[type="password"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #7a221e;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #691c1a;
}

footer {
    margin-top: 20px; /* Adiciona um espaço entre o login-box e o rodapé */
    width: 100%;
    text-align: center;
    font-size: 14px;
    color: #fff;
}
</style>
</head>
<body>

<div class="login-box">
    <!-- Logo -->
    <img src="/sistema/images/logo.png" alt="Logo Hospital Pacini">
    
    <form action="" method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <input type="submit" value="Entrar">
    </form>
    
    <?php if (isset($erro)) { echo "<p style='color: red;'>$erro</p>"; } ?>
</div>

<!-- Rodapé -->
Desenvolvido por Michel S. Carvalho | 2025


</body>
</html>
