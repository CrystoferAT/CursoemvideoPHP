<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo com Bootstrap e PHP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light text-center py-5">
    
    <header class="container mb-4">
        <h1 class="display-4 text-primary">
            <?php
                // Declara a variável $titulo com o valor "Curso PHP".
                $titulo = "Curso PHP";
                // Exibe o valor da variável $titulo na tela.
                echo $titulo;
            ?>
        </h1>
    </header>

    <section class="container p-4 bg-white rounded shadow-sm">
        <p>
            <?php 
                // Declara a variável $idade com o valor 28.
                $idade = 29;
                // Declara a variável $nome com o valor "Crystofer".
                $nome = "Crystofer";
                // Exibe uma string que combina as duas variáveis.
                echo "$nome tem $idade anos!<br>";
                echo "$nome Estuda Ads na UP<br>";
                echo " $titulo"
            ?>
        </p>
    </section>

    <footer class="mt-5 py-3 bg-dark text-white fixed-bottom">
        <p class="mb-0">&copy; Curso PHP</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>