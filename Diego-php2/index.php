<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eletro+</title>

    <style>
        body, h1, h2, h3, p, a {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #111;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

   
        header {
            width: 100%;
            background-color: #1a1a1a;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            box-sizing: border-box;
        }

        header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        header nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 15px;
        }

        header nav a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            transition: color 0.2s;
        }

        header nav a:hover {
            color: #aaa;
        }

      
        .apresentacao {
            text-align: center;
            margin: 80px 20px 50px 20px;
            max-width: 800px;
        }

        .apresentacao h2 {
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .apresentacao p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 15px;
            color: #ccc;
        }

        .apresentacao .localizacao {
            font-size: 16px;
            color: #aaa;
            margin-bottom: 30px;
        }

    
        .btn-agendamento {
            background-color: #333;
            color: #fff;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .btn-agendamento:hover {
            background-color: #555;
        }

       
        footer {
            margin-top: auto;
            padding: 20px 0;
            font-size: 14px;
            color: #aaa;
        }

        @media screen and (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px 20px;
            }

            header h1 {
                margin-bottom: 10px;
                font-size: 24px;
            }

            header nav {
                width: 100%;
                justify-content: flex-start;
                gap: 10px;
            }

            .apresentacao h2 {
                font-size: 26px;
            }

            .apresentacao p {
                font-size: 16px;
            }

            .btn-agendamento {
                width: 100%;
                text-align: center;
                padding: 12px 0;
            }
        }

        @media screen and (max-width: 480px) {
            .apresentacao h2 {
                font-size: 22px;
            }

            .apresentacao p {
                font-size: 14px;
            }

            .apresentacao .localizacao {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    
    <header>
        <h1>Eletro+</h1>
        <nav>
            <a href="index.php">Página Inicial</a>
            <a href="index.php#contato">Contato: (11)98765-4321</a>
        </nav>
    </header>

    <section class="apresentacao">
        <h2>Especialistas em Conserto de Eletrônicos</h2>
        <p>
            Na Eletro+, oferecemos serviços rápidos e confiáveis para celulares, computadores, TVs e outros aparelhos eletrônicos. 
            Nossa equipe é qualificada para diagnosticar e resolver problemas com precisão, garantindo que seu equipamento volte a funcionar perfeitamente.
        </p>
        <p class="localizacao">
            Estamos localizados em Venda Nova.
        </p>
        <a href="formulario.php" class="btn-agendamento">Agende Já</a>
    </section>

   
    <footer>
        &copy; 2025 Eletro+. Todos os direitos reservados.
    </footer>

</body>
</html>
