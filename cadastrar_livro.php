<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $ano = $_POST['ano'];
   $disponivel = $_POST['disponivel'];  


    $stmt = $pdo->prepare("INSERT INTO livros (titulo, autor, ano, disponivel) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titulo, $autor, $ano, $disponivel]);

    $mensagem = "Livro cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Cadastrar Livro</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #e6e9f0, #eef1f5);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-box {
      background: white;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 25px;
      color: rgb(135, 205, 233);
      font-size: 24px;
      font-weight: 600;
    }

    input, select {
      width: 90%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s ease-in-out;
    }

    input:focus, select:focus {
      outline: none;
      border-color: #4CAF50;
      box-shadow: 0 0 8px rgba(76, 175, 80, 0.3);
    }

    button {
      width: 100%;
      padding: 12px;
      background:rgb(104, 214, 241);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background:rgb(64, 236, 199);
    }

    .mensagem {
      margin-top: 20px;
      color: #388e3c;
      font-weight: bold;
      font-size: 16px;
    }

    .voltar {
      display: inline-block;
      margin-top: 25px;
      font-size: 14px;
      color: #555;
      text-decoration: none;
    }

    .voltar:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Cadastrar Livro</h2>
    <form method="post">
      <input type="text" name="titulo" placeholder="Título do livro" required>
      <input type="text" name="autor" placeholder="Autor" required>
      <input type="number" name="ano" placeholder="Ano de publicação" min="1000" max="2099">

      <select name="disponivel">
        <option value="1">Disponível</option>
        <option value="0">Indisponível</option>
      </select>

      <button type="submit">Cadastrar</button>
    </form>
    <?php if (isset($mensagem)) echo "<div class='mensagem'>$mensagem</div>"; ?>
    <a class="voltar" href="painel.php">← Voltar ao Painel</a>
  </div>
</body>
</html>
