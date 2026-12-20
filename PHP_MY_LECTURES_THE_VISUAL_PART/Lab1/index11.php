<?php

$a = "32"; // string
echo "Befor Convert the Data Type was " .gettype($a) ."<br>";
settype($a, "integer"); // $a is now integer
echo "After Convert the Data Type it became " .gettype($a);
echo "<hr size=4 color= red>";

$b = 32; // integer
echo "Befor Convert the Value was " . $b ."<br>";
settype($b, "string"); // $b is now string
$b = "adel ahmed alhajj" ;
echo "After Convert the Value it became " ;
echo var_dump($b)."<br>" ;
echo "<hr size=4 color= red>";

//variable $website is init
$website='Google.com';
//display the name of the we
echo 'Before using unset() the domain name of website is : '. $website. '<br>';
//unset the variable $website
unset($website);
//It will not display the name of the website
// echo 'After using unset() the domain name of website is : '. $website;
echo "<hr size=4 color= red>";

$var1 = 'test';
if(isset($var1)) {
echo "The variable $var1 is set. </br>";
var_dump($var1);
}

echo "<hr size=4 color= red>";

$f= 1;
if (isset($f))
    echo "F is set" ;
else echo "F is not set";

echo "<br>";
if (isset($b))
    echo "B is set";
else echo "B is not set";

echo "<hr size=4 color= red>";


?>