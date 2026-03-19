<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso em video php</title>
    <link rel="stylesheet" href="Css/Style.css">
</head>
<body>
    <header>
        <h1>Php</h1>
    </header>
    <div>
        <?php
        
            $v1 = $_GET["x"];
            $v2 = $_GET["y"];
       
            echo "<br> <h2>Valores Recebidos: $v1 e $v2</h2>";
            echo "<br> O valor absoluto de $v2 é". abs($v2); //valor absoluto
            echo "<br> O valor de $v1 <sup>$v2</sup>". pow($v2, $v2);//potencia
            echo "<br> A raiz de $v1 ".sqrt($v1);//raiz quadrada
            echo "<br> Ovalor arredondado de $v2 ".round($v2); //arredondamento
            echo "<br> A parte inteira de $v2 ".intval($v2);
            echo "<br> O valor de $v2 em moeda é R$". number_format($v2,2,",",".");
        ?>
    </div>
    <footer></footer>
</body>
</html>