<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $email, $senha]);

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Cadastro</title>
  <style>
   <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
  }

  body {
    background: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  .container {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
    width: 300px;
    text-align: center;
  }

  h1, h2 {
    margin-bottom: 20px;
    color: rgb(75, 175, 241);
  }

  input {
    width: 90%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
  }

  button {
    width: 100%;
    padding: 12px;
    background:rgb(97, 221, 238);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
  }

  button:hover {
    background:rgb(5, 137, 170);
    transition: background 1s ease;
  }

  a {
    display: block;
    margin-top: 15px;
    color: #4CAF50;
    text-decoration: none;
  }

  a:hover {
    text-decoration: underline;
  }

  .mensagem {
    margin-top: 15px;
    color: green;
    font-weight: bold;
  }

  .resultado {
    margin-top: 20px;
    text-align: left;
    color: #333;
  }

  .link-voltar {
    margin-top: 25px;
    color: #999;
    font-size: 14px;
  }
</style>

  </style>
</head>
<body>
  <div class="container">
    <h2>Cadastro de Usuário</h2>
    <form method="post">
      <input type="text" name="nome" placeholder="Nome" required><br>
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="senha" placeholder="Senha" required><br>
      <button type="submit">Cadastrar</button>
    </form>
    <a href="index.php" class="link-voltar">Voltar</a>
  </div>
</body>
</html>
