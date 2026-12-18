<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio09.css">
</head>

<body>
    <header>
        <h1>Informe um número</h1>
    </header>
    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="num">1 valor: </label>
            <input type="number" id="val1" name="val1" required>
            <label for="num">1 peso: </label>
            <input type="number" id="peso1" name="peso1" required>
            <label for="num">2 valor: </label>
            <input type="number" id="val2" name="val2" required>
            <label for="num">2 peso: </label>
            <input type="number" id="peso2" name="peso2" required>
            <input type="submit" value="Calcular">
        </form>
        <?php
        $val1 = $_POST['val1'] ?? 1;
        $peso1 = $_POST['peso1'] ?? 1;
        $val2 = $_POST['val2'] ?? 1;
        $peso2 = $_POST['peso2'] ?? 1;

        $ms = ($val1 + $val2) / 2;
        $mp = ($val1 * $peso1 + $val2 * $peso2) / ($peso1 + $peso2);

        echo "<h1>Cálculo das Médias:</h1>";

        echo "Analisando os valores <strong>" . $val1 . "</strong> e <strong>" . $val2 . "</strong><br>";

        echo "<ul><li>A <strong>Média Aritmética Simples</strong> entre os valores é igual a" . " <strong>" . number_format($ms, 2, ',', '.') . "</strong><br></li>";

        echo "<li>A <strong>Média Aritmética Ponderada</strong> entre os valores é igual a " . " <strong>" . number_format($mp, 2, ',', '.') . "</strong><br></li></ul>";
        ?>
    </main>
</body>

</html>