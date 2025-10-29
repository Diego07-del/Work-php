<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eletromecânica</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      text-align: center;
      background-color: #f6f6f6;
      color: #222;
      font-family: 'Inter', sans-serif;
    }

    h1 {
      font-weight: 600;
      margin-bottom: 5px;
    }

    h3 {
      color: #555;
      font-weight: 400;
      margin-top: 0;
    }

    form {
      background-color: #fff;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 30px;
      width: 320px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      text-align: left;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: 500;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      color: #222;
      background-color: #fafafa;
      box-sizing: border-box;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    input:focus, textarea:focus {
      outline: none;
      border-color: #000;
      box-shadow: 0 0 3px rgba(0, 0, 0, 0.3);
      background-color: #fff;
    }

    #mensagem {
      height: 100px;
      resize: none;
    }

    input[type="submit"] {
      background-color: #000;
      color: #fff;
      font-weight: 600;
      border: none;
      cursor: pointer;
      margin-top: 15px;
      transition: 0.3s;
      width: 100%;
      padding: 10px;
      border-radius: 6px;
    }

    input[type="submit"]:hover {
      background-color: #333;
    }
  </style>
</head>

<body>
  <h1>Assistência Eletro+</h1>
  <h3>Preencha o formulário abaixo</h3>

  <form id="form" action="relatorio.php?url=EletroAssistencia&versao=1.0" method="post">
    <label>Nome do cliente:</label>
    <input name="nome" type="text" placeholder="Nome" required>

    <label>Telefone para contato:</label>
    <input id="contato" name="contato" type="tel" placeholder="(xx) 9xxxx-xxxx"  maxlength="11" required>

    <label>Aparelho:</label>
    <input name="aparelho" type="text" placeholder="Telefone, Geladeira, TV..." required>

    <label>Marca do aparelho:</label>
    <input name="marca" type="text" placeholder="Xiaomi, Samsung, LG..." required>

    <label>Data de agendamento:</label>
    <input id="data" name="data" type="date" required>

    <label>Defeito do aparelho:</label>
    <textarea id="mensagem" name="mensagem" placeholder="Descreva o problema..." required></textarea>

    <input type="submit" value="Enviar requisição">
  </form>

  <script>
   
    const dataInput = document.getElementById("data");
    const hoje = new Date();
    const ano = hoje.getFullYear();
    const mes = String(hoje.getMonth() + 1).padStart(2, "0");
    const dia = String(hoje.getDate()).padStart(2, "0");
    const dataAtual = `${ano}-${mes}-${dia}`;
    dataInput.min = dataAtual;

    
    const telefoneInput = document.getElementById("contato");
    telefoneInput.addEventListener("input", () => {
      telefoneInput.value = telefoneInput.value.replace(/\D/g, ""); 
      if (telefoneInput.value.length > 11) {
        telefoneInput.value = telefoneInput.value.slice(0, 11); 
      }
    });
  </script>
</body>
</html>
