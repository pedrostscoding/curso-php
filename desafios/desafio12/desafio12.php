<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio12.css">
</head>

<body>
    <header>
        <h1>Calculadora de Tempo: </h1>
    </header>
    <main>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <label for="segundos">Qual é o total de segundos? </label>
            <input type="number" id="segundos" name="segundos" min="0" required>
            <input type="submit" value="Calcular">
        </form>
        <?php
        if (isset($_POST['segundos'])) {
            $total = $_POST['segundos'];
            $resto = $total;

            $semanas = intdiv($resto, 604800);
            $resto = $resto % 604800;

            $dias = intdiv($resto, 86400);
            $resto = $resto % 86400;

            $horas = intdiv($resto, 3600);
            $resto = $resto % 3600;

            $minutos = intdiv($resto, 60);
            $segundos = $resto % 60;

            echo "<h1>Totalizando tudo</h1>";

            echo "Analisando o valor que você digitou, <strong>" . $total . " segundos</strong><br>";
            echo "Equivale a um total de: ";
            echo "<ul>";
            echo "<li>Semanas: " . $semanas;
            echo "<li>Dias: " . $dias;
            echo "<li>Horas: " . $horas;
            echo "<li>Minutos: " . $minutos;
            echo "<li>Segundos: " . $segundos;
            echo "</ul>";
        }
        ?>
    </main>
</body>

</html>