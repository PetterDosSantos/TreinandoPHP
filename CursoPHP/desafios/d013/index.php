<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 013</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <style>
        img.nota{
            height: 50px;
            margin: 5px;
        }
    </style>

    <?php 
        $saque = $_REQUEST['saque'] ?? 0;
    ?>

    <main>
        <h2>Caixa Eletronico</h2>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="saque">Qual valor você deseja sacar?</label>
            <input type="number" name="saque" id="saque" step="5" required value="<?=$saque?>">
            <p>*Notas disponives: R$100, R$50, R$10 e R$5</p>
            <input type="submit" value="Sacar">
        </form>
    </main>

    <?php 
    $resto = $saque;
    $tot100 = floor($resto / 100);
    $resto = $resto % 100;

    $tot50 = floor($resto / 50);
    $resto = $resto % 50;

    $tot10 = floor($resto / 10);
    $resto = $resto %10;
    
    $tot5 = floor($resto / 5);
    $resto = $resto % 5;

    ?>

    <section>
        <main>
            <h2>Saque de <?= number_format($saque, 2, ",", ".") ?> realizado!</h2>
            <p>O caixa eletronico vai te entregar as seguintes notas...</p>
            <ul>
                <li><img src="/1imagens00-reais.jpg" alt="Nota de 100" class="nota"> X<?= $tot100 ?></li>
                <li><img src="imagens/50-reais.jpg" alt="Nota de 50" class="nota"> X<?= $tot50 ?></li>
                <li><img src="imagens/10-reais.jpg" alt="Nota de 10" class="nota"> X<?= $tot10 ?></li> 
                <li><img src="imagens/5-reais.jpg" alt="Nota de 5" class="nota"> X<?= $tot5 ?></li>   
            </ul>
        </main>
    </section>
</body>
</html>