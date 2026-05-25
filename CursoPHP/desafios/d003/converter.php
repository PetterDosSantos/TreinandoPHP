<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moedas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <main>
        <h1>Conversor de Moedas</h1>
        <?php
	    $cotação = 4.97;
	    $real = $_REQUEST["din"] ?? 0;
	
	    $dolar = $real / $cotação;
	
	    // echo "Seus R\$ " . number_format($real, 2, ",", ".") . " equivalem a US\$ " . number_format($dolar, 2, ",", ".") . " doláres!";
	    $padrão = numfmt_create("pt-BR", NumberFormatter::CURRENCY);

	    echo "<p>Seus " . numfmt_format_currency($padrão, $real, "BRL") . "
        equivalem a " . numfmt_format_currency($padrão, $dolar, "USD") . " doláres!</p>";
        ?>
        <input type ="button" value="&#x2B05; Voltar" onclick="history.go(-1)">
    </main>
</body>
</html>
	