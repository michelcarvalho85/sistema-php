<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nova_senha = $_POST['nova_senha'];
    $hash = md5($nova_senha);

    $sql = "UPDATE usuarios SET senha = :senha, primeiro_login = 0 WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'senha' => $hash,
        'id' => $_SESSION['usuario_id']
    ]);

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Alterar Senha</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background: url('/sistema/images/fundo.jpg') no-repeat center center fixed;
    background-size:cover;
}
.change-box {
    background:#ffffffee;
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
    width:350px;
    text-align:center;
}
.change-box h1 {
    margin-bottom:25px;
    color:#7a221e;
    font-size:28px;
    font-weight:600;
}
input[type="password"] {
    width:100%;
    padding:12px 15px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
}
button {
    background-color:#7a221e;
    border:none;
    color:white;
    padding:12px 0;
    width:100%;
    font-size:18px;
    border-radius:10px;
    cursor:pointer;
}
button:hover {
    background-color:#5a1815;
}
.info-msg {
    color:#333;
    margin-bottom:15px;
    font-size:14px;
}
</style>
</head>
<body>
<div class="change-box">
    <h1>Alterar Senha</h1>
    <p class="info-msg">Por segurança, altere sua senha antes de continuar.</p>
    <form method="post">
        <input type="password" name="nova_senha" placeholder="Nova senha" required>
        <button type="submit">Salvar Nova Senha</button>
    </form>
</div>
</body>
</html>
