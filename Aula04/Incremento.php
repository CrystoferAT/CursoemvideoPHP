<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operadores </title>
    <link rel="stylesheet" href="Css/Style.css">
</head>
<body>
    <header><h1>Operadores</h1></header>
    <div>
        <?php 
            $atual = $_GET["aa"];
            echo "O ano atual é R$ $atual e o ano que vem é ". ++$atual;
        ?>
    </div>
</body>
</html>