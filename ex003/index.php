<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos primitivos em PHP</title>
</head>
<body>
    <h1>Teste de tipos primitivos</h1>
    <?php 
    // $num = 010; // Octal
        // echo "O valor da variável é $num"; // 8

    // $v = "Pedro";
    // var_dump($v);

    // $num = (int) 3e2; // 3x10(2)
    // echo "O valor da variável é $num"; // 300

    // $num = (float)"950";
    // var_dump($num);

    // $casado = true;
    // print"O valor para casado é $casado"; // true -> 1 // false -> vazio

    // $vet = [6, 2.5, "Maria", false];
    // var_dump($vet); 

    class Pessoa {
        private string $nome;
    }

    $p = new Pessoa;
    var_dump($p);
     ?>
</body>
</html>