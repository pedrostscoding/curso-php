<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio08.css">
</head>

<body>
    <header>
        <h1>Informe um número</h1>
    </header>
    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="num">Digite um número: </label>
            <input type="number" id="num" name="num" required>
            <input type="submit" value="Calcular raízes">
        </form>
        <?php
        $numero = $_POST['num'] ?? 1;
        echo "<h1>Resultado final:</h1>";
        echo "Analisando o número <strong>" . $numero . "</strong> temos";
        echo "<ul>
                <li>A raiz quadrada é <strong>" . number_format(sqrt($numero), 2, ',', '.') . "</strong></li>
                <li>A raiz cúbica é <strong>" . number_format(pow($numero, 1/3), 2, ',', '.') . "</strong></li>
            </ul>";
        ?>
    </main>
</body>

</html>