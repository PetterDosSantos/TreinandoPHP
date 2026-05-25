<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 011</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php 
        $preco = $_REQUEST['preco'] ?? '0';
        $reaj = $_REQUEST['reaj'] ?? '0';
    ?>
    <main>
        <h2>Reajustador de preços</h2>
        <form action="<?= $_SERVER["PHP_SELF"] ?>" method="get">
            <label for="preco">Preço do produto R$</label>
            <input type="number" name="preco" id="preco" min="0.10" step="0.01" value="<?= $preco ?>">

            <label for="reaj">Qual sera o percentual do reajuste? (<strong><span id="p">?</span>%</strong>)</label>
            <input type="range" name="reaj" id="reaj" min="0" max="100" step="1" oninput= "mudaValor()" value= <?= $reaj ?>>

            <input type="submit" value="Reajustar">
        </form>
    </main>
    <?php 
        $aumento = $preco * $reaj / 100;
        $total = $preco + $aumento;
    ?>

    <section>
        <h2>Resultado do reajuste</h2>
        <p>O produto que custava R$<?= number_format($preco, 2, ",", ".")?>, com <strong><?= $reaj ?>% de aumento </strong>vai passar a custar <strong>$<?= number_format($total, 2, ",", ".") ?></strong> a partir de agora. </p>

    </section>
    
    <script>
        mudaValor()

        function mudaValor(){
            p.innerText = reaj.value;
        }
    </script>

</body>z
</html>