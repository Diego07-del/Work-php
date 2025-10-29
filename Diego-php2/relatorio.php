<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resumo</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      text-align: left;
      background-color: #f6f6f6;
      color: #222;
      font-family: 'Inter', sans-serif;
    }

    #div {
      width: 90%;
      max-width: 700px;
      background-color: #fff;
      border: 1px solid #ccc;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      border-radius: 10px;
      padding: 30px;
    }

    h1, h2, h4 {
      margin-top: 0;
      border-left: 4px solid #000;
      padding-left: 8px;
    }

    hr {
      border: none;
      border-top: 1px solid #ddd;
      margin: 20px 0;
    }

    label {
      font-weight: 600;
    }

    a {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #fff;
      background-color: #000;
      padding: 10px 20px;
      border-radius: 6px;
      transition: background-color 0.3s;
    }

    a:hover {
      background-color: #333;
    }

    .caixa-defeito {
        background-color: #f9f9f9;
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 10px;
        color: #222;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        width: 100%;
        max-width: 100%;
        height: 100px; 
        overflow-y: auto; 
        white-space: normal; 
        word-wrap: break-word; 
        box-sizing: border-box;
}

  </style>
</head>

<body>
  <div id="div">
    <h1>Relatório de Agendamento</h1>
    <hr>
    <?php
      if($_SERVER["REQUEST_METHOD"] == "POST"){
          $nome = $_POST["nome"];
          $contato = $_POST["contato"];
          $aparelho = $_POST["aparelho"];
          $data = $_POST["data"]; 
          $defeito = $_POST["mensagem"];
          $marca = $_POST["marca"];
      }

      if(isset($_GET["url"]) && isset($_GET["versao"])){
          $url = $_GET["url"];
          $versao = $_GET["versao"];
      }

      echo "<h2>Dados Pessoais</h2>";
      echo "<label>Nome:</label> $nome<br>";
      echo "<label>Contato:</label> $contato<br><br>";

      echo "<h2>Eletrônico</h2>";
      echo "<label>Tipo de aparelho:</label> $aparelho<br>";
      echo "<label>Marca:</label> $marca<br><br>";

     echo "<label><b>Defeito: </b></label><br>";
     echo "<div class='caixa-defeito'>" . htmlspecialchars($defeito) . "</div><br>";


      echo "<h2>Agendamento</h2>";
      echo "$data<br><br>";

      echo "<h4>Fonte: $url.$versao</h4>";
    ?>
    <hr>
    <a href="index.php" id="url">Reagendar</a>
  </div>
</body>
</html>
