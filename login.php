<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Email ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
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
    box-shadow: 12px 12px 12px rgb(0, 0, 0);
    width: 300px;
    text-align: center;
  }

  h1, h2 {
    margin-bottom: 20px;
    color: rgb(105, 210, 218);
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
    background:rgb(18, 128, 118);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
  }

  button:hover {
    background:rgb(7, 143, 177);
    transition: background 1s ease;
  }

  a {
    display: block;
    margin-top: 15px;
    color:rgb(78, 218, 228);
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
    <h2>Login</h2>
    <form method="post">
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="senha" placeholder="Senha" required><br>
      <button type="submit">Entrar</button>
    </form>
    <?php if (!empty($erro)) echo "<p class='mensagem' style='color:red;'>$erro</p>"; ?>
    <a href="index.php" class="link-voltar">Voltar</a>
  </div>
</body>
</html>
