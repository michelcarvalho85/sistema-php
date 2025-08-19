<?php
session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['usuario' => $usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && md5($senha) === $user['senha']) {
        $_SESSION['usuario_id'] = $user['id'];

        if ($user['primeiro_login'] == 1) {
            header("Location: alterar_senha.php");
            exit;
        } else {
            header("Location: dashboard.php");
            exit;
        }
    } else {
        echo "Usuário ou senha inválidos!";
    }
}
?>
<form method="post">
    Usuário: <input type="text" name="usuario" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button type="submit">Entrar</button>
</form>
