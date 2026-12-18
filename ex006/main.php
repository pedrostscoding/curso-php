<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício PHP</title>
    <link rel="stylesheet" href="ex006.css">
</head>
<body>
    <?php 
    $valor1 = $_GET['v1'] ?? 0;
    $valor2 = $_GET['v2'] ?? 0;
    ?> 
    <main>
        <h1>Somando Valores</h1>
        <form action="<?=$_SERVER['PHP_SELF'] ?>" method="get">
            <label for="v1">Valor 1</label>
            <input type="number" name="v1" id="v1" value="<?=$valor1?>">
            <label for="v2">Valor 2</label>
            <input type="number" name="v2" id="v2" value="<?=$valor2?>">
            <input type="submit" value="Somar">
        </form>

        <section>
            <h2>Resultado da Soma</h2>
            <?php echo "<p>A soma de " . $valor1 . " + " . $valor2 . "<strong> é igual a</strong> " . ($valor1 + $valor2) . "</p>"; ?>
        </section>
    </main>
</body>
</html>