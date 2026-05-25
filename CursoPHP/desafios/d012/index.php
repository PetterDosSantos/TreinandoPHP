<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 012</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
    $total = $_REQUEST['seg'] ?? 0;

    ?>
    
    <main>
        <h2>Calculadora do Tempo</h2>
            <form action="<?= $_SERVER["PHP_SELF"] ?>" method="get">
            <label for="seg">Qual é o total de segundos? </label>
            <input type="number" name="seg" id="seg" min="0" step="1" required value="<?= $total ?>">
            <input type="submit" value="Calcular">
             
        </form>
    </main>
    
    <?php 

    $sobra = $total;
    
    $semana = (int)($sobra / 604_800);
    $sobra = $sobra % 604_800;

    $dias = (int)($sobra / 86_000);
    $sobra = $sobra % 86_000;

    $horas = (int)($sobra / 3_600); 
    $sobra = $sobra % 3_600;

    $minutos = (int)($sobra / 60); 
    $sobra = $sobra % 60;

    $segundos = $sobra;
    ?>

    <section>
        <main>
            <h2>Totalizando tudo!</h2>
            <p>Analizando o valor que você digitou,<strong> <?=number_format($total, 2, ",",".") ?> segundos </strong> equivalem  a um total de:</p>

            <ul><li><?=$semana?> semanas</li>
                <li><?= $dias ?> dias</li>
                <li><?= $horas ?> horas</li>
                <li><?= $minutos ?> minutos</li>
                <li><?= $segundos ?> segundos</li>
            </ul>
        </main>
    </section>

</body>
</html>