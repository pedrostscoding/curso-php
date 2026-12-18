<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio06.css">
</head>

<body>
    <header>
        <h1>Anatomia de uma divisão</h1>
    </header>

    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="dividendo">Dividendo: </label>
            <input type="number" id="dividendo" name="dividendo" required>
            <label for="divisor">Divisor: </label>
            <input type="number" id="divisor" name="divisor" required>
            <input type="submit" value="Analisar">
        </form>
        <?php
        if ($_POST['divisor'] == 0) {
            echo "<p class='erro'>Erro: Divisão por zero não é permitida.</p>";
            exit;
        }
        echo "<h1>Estrutura da Divisão</h1>";
        $dividendo = $_POST['dividendo'] ?? 0;
        $divisor = $_POST['divisor'] ?? 0;
        $quociente = intdiv($dividendo, $divisor);
        $resto = $dividendo % $divisor;
        ?>

        <table class="resultado">
            <tr>
                <td><?= $dividendo ?></td>
                <td><?= $divisor ?></td>
            </tr>
            <tr>
                <td class="resto"><?= $resto ?></td>
                <td><?= $quociente ?></td>
            </tr>
        </table>

    </main>
</body>

</html>