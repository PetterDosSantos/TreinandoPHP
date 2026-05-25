<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Sucessor e Antecessor</h1>
    </header>
    <main>
        <?php 
            $number = $_GET["number"];
            $sucessor = $number + 1;
            $antecessor = $number - 1;

            echo "<p> O sucessor de <strong>$number</strong> é <strong>$sucessor</strong> </p>";
            echo "<p> O antecessor de <strong>$number</strong> é <strong>$antecessor</strong> </p>";
           
        ?>
            <input type ="button" value="Voltar" onclick="history.go(-1)">
    </main>
</body>
</html>