<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métodos</title>
</head>
<body>
    <pre>
        <?php
            require_once 'caneta.php';
            $c1 = new Caneta();
            $c1 -> setModelo("Fabre Castel");
            $c1 -> setPonta(1.5);
            print_r($c1);
        
        ?>
    </pre>
</body>
</html>