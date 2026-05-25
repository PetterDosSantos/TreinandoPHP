<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 006</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $dividendo= $_GET['dividendo'] ?? 0;
        $divisor= $_GET['divisor'] ?? 1;
    ?>

    <main>
        <h1>Anatomida da divisão</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>">
            <label for="dividendo">Dividendo:</label>
            <input type="number" name="dividendo" id ="dividendo" min="0" value=<?= $dividendo ?>>
            <label for="divisor">Divisor:</label>
            <input type="number" name="divisor" id="divisor" min="1" value=<?= $divisor ?>>
            <button type="submit" name="calcular">Calcular</button>
        </form>
    </main>

    <section>
        <main>
            <h2>Estrutura da Divisão</h2>
            <?php 
                $quociente = $dividendo / $divisor;
                $resto = $dividendo % $divisor;
            ?>

            <table class ="divisao">
                <tr>
                    <td><?= $dividendo ?></td>
                    <td><?= $divisor ?></td> 
                </tr>
                <tr>
                    <td><?= $quociente ?></td>
                    <td><?= $resto ?></td>
                </tr>
            </table>
        </main>
    </section>
        
</body>
</html>