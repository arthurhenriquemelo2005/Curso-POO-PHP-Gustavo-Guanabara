<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio POO</title>
</head>

<body>

    <?php

    require_once 'carro.php';

    $carro1 = new Carro;

    $carro1->modelo = "Corolla";
    $carro1->cor = "Preto";
    $carro1->rodas = true;
    $carro1->porta = true;
    $carro1->acelerador = true;
    $carro1->buzina = true;
    $carro1->ligado = false;

    echo "<h3>Carro 1</h3>";
    $carro1->Buzinar();
    echo "<br>";
    $carro1->Andar();
    echo "<br>";
    $carro1->Desligar();
    echo "<br>";
    $carro1->Andar();

    $carro2 = new Carro;


    echo "<h3>Carro 2</h3>";

    $carro2->modelo = "Civic";
    $carro2->cor = "Cinza";
    $carro2->rodas = true;
    $carro2->porta = true;
    $carro2->acelerador = true;
    $carro2->buzina = true;
    $carro2->ligado = true;

  
    $carro2->Andar();




    ?>

</body>

</html>