<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Calculando valores</h1>
        <?php 
                // Capturando os dados do formulário retroalimentando a própria página        
                $v1 = $_GET["v1"] ?? 0;
                $v2 = $_GET["v2"] ?? 0;
        ?>
        <form action="<?= $_SERVER['PHP_SELF']; ?>" method="get">
            <label for="v1">Valor 1</label>
            <input type="number" name="v1" id="v1" value="<?= $v1 ?>">
            <label for="v2">Valor 2</label>
            <input type="number" name="v2" id="v2" value="<?= $v2 ?>">
            <input type="submit" value="Somar">
        </form>
    
    </main>
    <main>
     <section id="resultado">

            <h2>Resultado da soma</h2>
            <?php 
            $soma = $v1 + $v2;
            echo "<p>A soma entre $v1 e $v2 é igual a <strong>$soma</strong></p>";
            ?>

    </section>
    </main>
</body>
</html>