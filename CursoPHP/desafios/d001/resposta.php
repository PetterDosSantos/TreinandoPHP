<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Desafio PHP</title>
</head>
<body>
    <main>
        <?php 
            $number = $_REQUEST["number"];
            $sucessor = $number + 1;
            $antecessor = $number - 1;

            echo "<h2> Analisando o número <strong>$number</strong> </h2>";
            echo "<p> O sucessor de <strong>$number</strong> é <strong>$sucessor</strong> </p>";
            echo "<p> O antecessor de <strong>$number</strong> é <strong>$antecessor</strong> </p>";
           
        ?>
            <input type ="button" value="&#x2B05; Voltar" onclick="history.go(-1)">
    </main>
</body>
</html>