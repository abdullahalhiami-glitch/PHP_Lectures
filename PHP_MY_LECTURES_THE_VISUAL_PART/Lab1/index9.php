<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        $cars = array("Volvo", "BMW","Toyota");
        echo "<h2> <u>";
        var_dump($cars);
        echo "</u> </h2>";

        foreach($cars as $car){
            echo "<h2> <u>";
            echo var_dump($car);
            echo "</u> </h2>";
        }

            $x = 5985;
            var_dump(is_int($x));
            var_dump(is_float($x));
            var_dump(is_string($x));
            var_dump(is_array($x));
            var_dump(is_array($cars));
            $x = 59.85;
            var_dump(is_int($x));
            echo (int)is_array($cars);

    ?>
</body>
</html>