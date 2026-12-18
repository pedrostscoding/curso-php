<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="desafio01.css">
</head>

<body>
    <header>
        <h1>Resultado do processamento</h1>
    </header>
    <main>
        <?php 
        $numero = $_GET["numero"];
        echo "O número digitado foi <strong>$numero</strong>.<br>";
        echo "O antecessor de $numero é <strong>" . ($numero - 1) . "</strong>.<br>";
        echo "O sucessor de $numero é <strong>" . ($numero + 1) . "</strong>.<br>";
        ?>
         <p><a href="javascript:history.go(-1)">Voltar para a página anterior</a></p>
    </main>
</body>

</html>