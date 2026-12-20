<?php

// if('10user1' == 10)
//     echo "10user1 == 0 yes<br>";
// else
//     echo "10user1 == 0 no<br>";

// if('' == 0)
//     echo "'' == 0 yes<br>";
// else
//     echo "'' == 0 no<br>";

// if(0 == false)
//     echo "0 == false yes<br>";
// else
//     echo "0 == false no<br>";

// if('' == false)
//     echo "'' == false yes<br>";
// else
//     echo "'' == false no<br>";

// if(-10 == true)
//     echo "-10 == true yes<br>";
// else
//     echo "-10 == true no<br>";

define("AAA","Mostaf ");
const BBB = "Khaled ";
$var1;
$var2 = null;
$var3 = '';

if(defined("AAA"))
    echo AAA . "<br>";

if(defined("BBB"))
    echo BBB . "<br>";

if(defined("CCC"))
    echo CCC . "<br>";

if(isset($var1))
    echo '<br>$var1 is set' .$var1 ;

if(isset($var2))
    echo '<br>$var2 is set';

if(isset($var3))
    echo '<br>$var3 is set<br>';

if(isset($var4))
    echo '<br>$var4 is set<br>';

// define("CITY", "Ibb");
// echo CITY;
// echo "<br>";
// echo city;

// default is setting to true
// define("CITY", "Ibb", false);
// echo CITY;
// echo "<br>";
// echo city

define("cars", ["Alfa Romeo","BMW","Toyota"]);
echo cars[0];

// case-sensitive constant name
define("GREETING", "Welcome to Study");
echo GREETING;

// define("GREETING", "Welcome to W3Schools.com!", true);
// echo greeting;
?>