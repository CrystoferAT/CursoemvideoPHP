<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/Style.css">
    <title>Soma e Multiplicação</title>
</head>
<body>
    <div>
        <?php
            $n1 = $_GET["a"];
            $n2 = $_GET["b"];
            $tipo = $_GET["op"];
            echo "Os vaores passados foram $n1 e $n2<br>";
            $res = ($tipo == "s")? $n1+$n2:$n1*$n2;
            echo "O resultado é $res"
        ?>
    </div>
</body>
</html>