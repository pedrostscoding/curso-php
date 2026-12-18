<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio10.css">
</head>

<body>
    <header>
        <h1>Calculando a sua idade:</h1>
    </header>
    <main>
        <?php $anoatual = date('Y')?>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="anoNasc">Em que ano você nasceu? </label>
            <input type="number" id="anoNasc" name="anoNasc" required>
            <label for="num">Quer saber sua idade em que ano? Atualmente estamos em <strong>
            <?= $anoatual ?></strong>: </label>
            <input type="number" id="ano" name="ano" required>
            <input type="submit" value="Calcular Idade">
        </form>
        <?php
        $anoNasc = $_POST['anoNasc'] ?? 2000;
        $ano = $_POST['ano'] ?? 2000;

        $calcIdade = $ano - $anoNasc;

        echo "Em<strong> " . $ano. "</strong> você se encontra com <strong>" . $calcIdade. " </strong> anos";


        ?>
    </main>
</body>

</html>