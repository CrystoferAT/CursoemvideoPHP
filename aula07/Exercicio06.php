<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/Style.css">
    <title>Igual Identico</title>
</head>
<body>
    <div>
        <?php
            $ano = $_GET["an"];
            $idade = 2026 - $ano;
            echo "Quem nasceu em $ano tem $idade anos de idade.<br/>";
            $tipo = ($idade>=18 && $idade<65)?"Obrigatorio!":"Não obrigatorio!";
            echo "E dessa forma seu voto é $tipo";

        ?>
    </div>
</body>
</html>