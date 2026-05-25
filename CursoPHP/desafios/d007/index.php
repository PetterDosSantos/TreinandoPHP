<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 007</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <?php 
        $salario = $_GET['salario'] ?? 0;
    ?>

    <main>
        <h1>Informe seu salario!</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="salario">Salário R$:</label>
            <input type="number" name="salario" id="salario" value="<?= "$salario" ?>" step="0.01">
            <p>Considerando o Salario minimo de 1650</p>
            <button type="submit" name="calcular">Calcular</button>
        </form>
        <?php       
            $salarioMinimo = 1650;
            $quantidadeSalarios = $salario / $salarioMinimo;
        ?>
    </main>

    <section>
        <main>
            <h2>Resultado final</h2>
            <?php 
                echo "<p>Quem recebe um salário de <strong>R$ $salario</strong> ganha <strong>R$ " . ($salario * 12) . "</strong> por ano.</p>";
                echo "<p>Isso equivale a <strong>" . number_format($quantidadeSalarios, 0, ',', '.' ) . "</strong> salários mínimos + <strong>" . number_format(fmod($salario, $salarioMinimo), 2, ',', '.' ) . "</strong> reais.</p>";
            ?>
        </main>
    </section>
</body>
</html>