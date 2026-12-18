<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio07.css">
</head>

<body>
    <header>
        <h1>Informe seu salário</h1>
    </header>
<?= $min = 1621; ?>
    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="salario">Salário (R$): </label>
            <input type="number" id="salario" name="salario" required>
            <p>Considerando o mínimo de <strong>R$ <?= number_format($min, 2, ',', '.') ?></strong></p>
            <input type="submit" value="Calcular">
        </form>
        <?php
        $salario = $_POST['salario'] ?? 0;
        $resto = $salario % $min;
        $calculo = intdiv($salario, $min);
        echo "Quem recebe um salário de R$ " . number_format($salario, 2, ',', '.') . "<br> ganha <strong>" . floor($calculo) . "</strong> salários mínimos + R$ " . number_format($resto, 2, ',', '.');
        ?>
    </main>
</body>

</html>