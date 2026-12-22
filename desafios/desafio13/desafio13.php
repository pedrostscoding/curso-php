<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio13.css?v=2">
</head>

<body>
    <header>
        <h1>Caixa Eletrônico: </h1>
    </header>
    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="valor">
                <h2>Quanto você quer sacar? (R$)</h2>
            </label>
            <input type="number" id="valor" name="valor" required>
            <p>Notas disponíveis: R$ 100, R$
                50, R$ 10, R$ 5</p>
            <input type="submit" value="Sacar">
        </form>
        <?php

        if (isset($_POST['valor'])) {
        $valorReal = (int) $_POST['valor'];
        
        if ($valorReal <= 0 || $valorReal % 5 !== 0) {
        echo "Não foi possível sacar este valor";
        } else { 
            $valorReal = $_POST['valor'];

            $cemReais = intdiv($valorReal, 100);
            $resto = $valorReal % 100;

            $cinquentaReais = intdiv($resto, 50);
            $resto = $resto % 50;

            $dezReais = intdiv($resto, 10);
            $resto = $resto % 10;

            $cincoReais = intdiv($resto, 5);

            echo "<h1>Saque de R$ " . number_format($valorReal, 2, ",", ".") . " realizado<br></h1>";
            echo "O site eletrônico vai te entregar as seguintes notas: <br>";
        }
        }
        ?>

            <ul>
                <li><img class="cedulas" src="imgs/cem.jpg" alt="nota de cem">x<?=$cemReais?></li>
                <li><img class="cedulas" src="imgs/cinquenta-removebg.png" alt="nota de cinquenta">x<?= $cinquentaReais ?></li>
                <li><img class="cedulas" src="imgs/Anverso_da_cédula_de_10_reais.png" alt="nota de dez">x<?= $dezReais ?></li>
                <li><img class="cedulas" src="imgs/cinco-removebg.png" alt="nota de cinco">x<?= $cincoReais ?></li>
            </ul>

        <?php
        
        ?>
    </main>
</body>

</html>