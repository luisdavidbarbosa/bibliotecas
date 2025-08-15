<?php
require 'db.php';
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busca = "%" . $_POST['busca'] . "%";
    $stmt = $pdo->prepare("SELECT * FROM livros WHERE titulo LIKE ? OR autor LIKE ?");
    $stmt->execute([$busca, $busca]);
    $livros = $stmt->fetchAll();

    if ($livros) {
        foreach ($livros as $livro) {
            $status = $livro['disponivel'] ? "<span class='disponivel'>Disponível</span>" : "<span class='indisponivel'>Indisponível</span>";
            $resultado .= "
                <div class='livro'>
                    <strong>ID:</strong> {$livro['id']}<br>
                    <strong>Título:</strong> {$livro['titulo']}<br>
                    <strong>Autor:</strong> {$livro['autor']}<br>
                    <strong>Ano:</strong> {$livro['ano']}<br>
                    <strong>Status:</strong> $status
                </div>
            ";
        }
    } else {
        $resultado = "<p class='mensagem'>Nenhum livro encontrado.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Pesquisar Livro</title>
  <style>
    body {
      background: #f0f0f0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 50px;
    }

    h2 {
      margin-bottom: 20px;
      color: rgb(6, 212, 51);
    }

    form {
      background: white;
      padding: 30px;
      
      border-radius: 12px rgb(6, 212, 51);
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      width: 300px;
      text-align: center;
    }

    input[type="text"] {
      width: 90%;
      padding: 12px;
      margin-bottom: 15px;
      border: 3px solid rgb(6, 212, 51);
      border-radius: 10px;
    }

    button {
      width: 90%;
      padding: 12px;
      background:rgb(151, 226, 191);
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background:rgb(6, 212, 51);
      transition: background 1s ease;
    }

    .mensagem {
      margin-top: 20px;
      color: red;
      font-weight: bold;
    }

    .resultado {
      margin-top: 30px;
      width: 90%;
      max-width: 600px;
    }

    .livro {
      background: white;
      margin-bottom: 15px;
      padding: 20px;
      border-left: 6px solid rgb(135, 230, 178);
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    }

    .disponivel {
      color: rgb(0, 255, 21);
      font-weight: bold;
    }

    .indisponivel {
      color: rgb(253, 22, 5);
      font-weight: bold;
    }

    .voltar {
      margin-top: 30px;
      color: #555;
      text-decoration: none;
      font-size: 14px;
    }

    .voltar:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <h2>Pesquisar Livro</h2>

  <form method="post">
    <input type="text" name="busca" placeholder="Digite título ou autor" required>
    <button type="submit">Buscar</button>
  </form>

  <div class="resultado"><?= $resultado ?></div>

  <a class="voltar" href="painel.php">← Voltar ao Painel</a>

</body>
</html>
