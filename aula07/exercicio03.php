<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/Style.css">
    <title>MEDIA</title>
</head>
<body>
    <div>
        <?php
            $nota1 = $_GET["a"];
            $nota2 = $_GET["b"];
            $m = ($nota1+$nota2)/2; 

            echo "A média das notas é : $m<br/>";

            $sit = ($m>=6)  ? "Aprovado" : "Reprovado";
            echo "Voce foi : $sit";
            echo "<BR>Outra forma : " . (($m>=6)  ? "Aprovado" : "Reprovado");

        ?>
    </div>
</body>
</html>