<?php
    $var0;
    $var1 = 30;
    $var2 = '10User1';
    $var3 = 'a10';
    $var4 = true;
    $var5 = false;
    $var6 = null;
    $var7 = '10a20';
    $var8 = '20.13hhr60.12';

    $var9 = isset($var1);
    $var10 = empty($var0); // 1
    $var11 = empty($var1); // 0
    // unset($var3)
    $var12 = isset($var3); // 0

    echo "isset=> " . (int)$var9 . "<br>";
    echo "empty=> " . (int)$var10 . "<br>";
    echo "empty=> " . (int)$var12 . "<br>";

    echo "gettype($var1) => " . gettype($var1). "<br>";
    echo "gettype($var2) => " . gettype($var2). "<br>";
    echo "gettype($var3) => " . gettype($var3). "<br>";
    echo "gettype($var4) => " . gettype($var4). "<br>";
    echo "gettype($var5) => " . gettype($var5). "<br>";
    echo "gettype($var6) => " . gettype($var6). "<br>";
    echo "gettype($var7) => " . gettype($var7). "<br>";
    echo "gettype($var8) => " . gettype($var8). "<br>";

    echo var_dump($var1). "<br>";
    echo var_dump($var2). "<br>";
    echo var_dump($var3). "<br>";
    echo var_dump($var4). "<br>";
    echo var_dump($var5). "<br>";
    echo var_dump($var6). "<br>";
    echo var_dump($var7). "<br>";
    echo var_dump($var8). "<br>";


    $x = 5985;
    var_dump(is_int($x));
    var_dump(is_float($x));
    var_dump(is_string($x));
    var_dump(is_array($x));

    $x = 59.85;
    var_dump(is_int($x));

?>