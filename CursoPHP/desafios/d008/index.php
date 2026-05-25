<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 008</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
        $numero = $_GET['numero'] ?? 0;

    ?>
    <main>
        <h1>Informe um numero!</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="numero">Número:</label>
            <input type="number" name="numero" id="numero" value="<?= $numero ?>">
            <button type="submit" name="calcular">Calcular</button>
            
        </form>
    </main>
        <section>
            <section id="resultado">
                <h2>Resultado final</h2>
                <?php
                    echo "<p>Analisando o <strong>número $numero</strong>, termos:</p>";
                    echo "<ul><li>A sua raiz quadrada: " . number_format(sqrt($numero), 3, ',', '.' ) . "</li>";
                    echo "<li> A sua raiz cúbica: " . number_format(pow($numero, 1/3), 3, ',', '.' ) . "</li>";

                ?>
            </section>
        </section>
</body>
</html>