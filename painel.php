<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Painel</title>
  <style>
    body {
      background: #f2f2f2;
      font-family: sans-serif;
      text-align: center;
      padding-top: 100px;
    }
    h1 {
      text-decoration: underline;
      margin-bottom: 40px;
      color:rgb(138, 223, 166);
    }
    a {
      display: block;
      width: 220px;
      margin: 20px auto;
      padding: 15px;
      box-shadow: 10px 15px 12px rgb(0, 0, 0);
      background:rgb(53, 117, 77);
      color:rgb(121, 185, 245);
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
    }
    a:hover {
      background: #1976D2;
    }
  </style>
</head>
<body>
  <h1>Painel da Biblioteca</h1>
  <a href="cadastrar_livro.php">Cadastrar Livro</a>
  <a href="pesquisar.php">Pesquisar Livro</a>
  <a href="logout.php">Sair</a>
</body>
</html>
