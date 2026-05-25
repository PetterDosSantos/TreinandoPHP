<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisador de números reais</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Analisador de números rais</h1>
        <?php 
            $num = $_POST["num"] ?? 0;

            echo "<p>Analisando o número <strong>" . number_format($num, 3, ",", ".") . " </strong>informado pelo o usuário...</p>";

            $int = (int)$num;
            $frac = $num - $int;

            echo "<ul><li>A parte inteira do número " . number_format($int, 0, ",", ".") . "</li>";
            echo "<li>A parte fracionária do número " . number_format($frac, 3, ",", ".") . "</li></ul>";
        ?>
            <button onclick = "javascript:history.go(-1)">&#x2B05; Voltar</button>
    </main>
</body>
</html>