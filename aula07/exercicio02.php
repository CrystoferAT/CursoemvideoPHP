<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/Style.css">
    <title>Igual Identico</title>
</head>
<body>
    <div>
        <?php
            $a =3;
            $b ="3";
            $r = $a == $b ? "SIM" : "NAO";
            $r2 = $a === $b ? "SIM" : "NAO";

            echo "A variavel A é igual a B ? A resposta é : $r<br/>";
            echo "A variavel A é identica a B ? A resposta é : $r2<br/>";
            echo"As variaveis $a é igual a $b" .($a == $b? "<br/> São iguais!":"<br/> Não são iguais!");
            echo"<br/>As variaveis $a é identica a $b" .($a === $b? "<br/> São identicas!":"<br/> Não são identicas!");

        ?>
    </div>
</body>
</html>