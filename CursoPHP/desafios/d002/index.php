<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Trabalhando com Números Aleatórios</h1>
        <?php 
        $min = 0;
        $max = 100;

        $num = mt_rand($min, $max);
        echo "<h2> Gerando um número aleatório entre <strong>$min</strong> e <strong>$max</strong> </h2>";
        echo "<p> O número gerado foi <strong>$num</strong> </p>";
        ?>
        <input type ="button" value="&#x1F504; Gerar número aleatório" onclick="window.location.reload()">
    </main>
</body>
</html>