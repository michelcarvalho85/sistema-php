<?php
session_start();
require 'conexao.php';

// Redireciona se não estiver logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Obtém o link do dashboard do usuário
$stmt = $pdo->prepare("SELECT link_dashboard FROM usuarios WHERE id = :id");
$stmt->execute(['id' => $_SESSION['usuario_id']]);
$link = $stmt->fetchColumn();

// Se não houver link, exibe mensagem de erro
if (!$link) {
    echo "<p style='color:red; font-family:Arial;'>Dashboard não configurado para este usuário.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pessoal</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
    }

    .header {
      position: relative;
      background-color: #7a221e;
      color: white;
      padding: 15px 20px;
      text-align: center;
    }

    .header h2 {
      margin: 0;
      font-size: 24px;
    }

    .logout-button {
      position: absolute;
      right: 20px;
      top: 15px;
      background-color: #ffffff;
      color: #7a221e;
      padding: 8px 15px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      font-size: 14px;
      transition: 0.2s ease;
    }

    .logout-button:hover {
      background-color: #f0f0f0;
    }

    iframe {
      border: none;
      width: 100%;
      height: calc(100vh - 60px); /* ajusta altura com base no cabeçalho */
    }
  </style>
</head>
<body>
  <div class="header">
    <h2>Indicador</h2>
    <a href="logout.php" class="logout-button">Sair</a>
  </div>

  <iframe src="<?= htmlspecialchars($link) ?>"></iframe>
</body>
</html>
