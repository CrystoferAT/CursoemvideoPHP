<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operadores </title>
    <link rel="stylesheet" href="Css/Style.css">
</head>
<body>
    <header><h1>Referencias</h1></header>
    <div>
        <?php 
            $a = 3;
            $b = &$a;
            $b += 5;
            echo "A vale  $a e b vale $b ";
        ?>
    </div>
</body>
</html>