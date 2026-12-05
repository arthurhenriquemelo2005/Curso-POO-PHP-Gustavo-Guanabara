<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 03 POO</title>
</head>
<body>
    
    <pre>
        <?php
            require_once 'aula03.php';
            $c1 = new Caneta;
            $c1 -> modelo = "BIC cristal";
            $c1 -> cor = "Azul";
            $c1 -> modelo = 1.0;
            $c1 -> rabiscar();
            $c1 -> tampar();
            var_dump($c1);
            print_r($c1);
        
        ?>
    </pre>

</body>
</html>