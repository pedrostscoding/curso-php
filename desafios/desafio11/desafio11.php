<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio11.css">
</head>

<body>
    <header>
        <h1>Reajustador de Preços:</h1>
    </header>
    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="anoNasc">Preço do Produto </label>
            <input type="number" step="0.01" id="prod" name="prod" required>
            <label for="reajuste">Qual será o percentual de reajuste? <strong><span id="valor">  0</span></strong>%</label>
            <input type="range" id="reajuste" name="reajuste" min="0" max="100" step="1" value="0" oninput="document.getElementById('valor').innerText = this.value">
            <input type="submit" value="Calcular Percentual">
        </form>
        <?php
        $precoProd = $_POST['prod'] ?? 19.99;
        $reajusteProd = $_POST['reajuste'] ?? 0;

        $reajuste = $precoProd + (($precoProd / 100) * $reajusteProd);

        echo"<h1>Resultado do Reajuste</h1>";

        echo "O produto que custava <strong>R$ " . $precoProd . "</strong> com <strong>" . $reajusteProd. "%</strong> de aumento, vai passar a custar <strong>R$ " . $reajuste."</strong";


        ?>
    </main>
</body>

</html>