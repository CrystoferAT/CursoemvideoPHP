<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/Style.css">
    <title>Aula07 PHP Operador unario</title>
</head>
<body>
    <div>
        <?php  
            $n1 = $_GET["a"];
            $n2 = $_GET["b"];
            $maior = $n1 > $n2 ? $n1 : $n2;

            echo " O numero maior é $maior"
        ?>
    </div>
</body>
</html>