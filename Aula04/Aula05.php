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
            $n1 = $_GET["a"];
            $n2 = $_GET["b"];
            $s = $n1 + $n2;                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         
            $m = ($n1+$n2)/2;
            
            echo "<h2>Valores recebidos: $n1 e $n2 </h2>";
            echo "<br>A soma entre $n1 e $n2 é = $s";
            echo "<br> A soma vale ". ($n1+$n2);
            echo "<br> A subtração vale ". ($n1-$n2);
            echo "<br> A multiplicação vale ". ($n1*$n2);
            echo "<br> A divisão vale ". ($n1/$n2);
            echo "<br> A exponenciação vale ". ($n1**$n2);
            echo "<br> A média vale $m";

        ?>
    </div>
    <footer></footer>
</body>
</html>