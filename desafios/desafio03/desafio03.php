<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio03.css">
</head>

<body>
    <main>
        <?php
        $cotacao = 5.22;
        $numero = $_GET["converter"] ?? '';

        if (!is_numeric($numero) || $numero <= 0) {
            echo "<p>Por favor, digite um valor maior que zero.</p>";
        } else {
            $dolar = $numero / $cotacao;
            echo "<p>R$ " . number_format($numero, 2, ',', '.') .
                " em dólar é: US$ " . number_format($dolar, 2, ',', '.') . "</p>";
        }
        ?>

        <p><a href="javascript:history.go(-1)">Voltar para a página anterior</a></p>
    </main>
</body>

</html>