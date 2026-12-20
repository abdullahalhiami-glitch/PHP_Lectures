<?php

$a = 10;
$b = 20;
echo $a <=> $b; // -1 (because 10 < 20)
echo "<br>";
echo $b <=> $a; // 1 (because 20 > 10)
echo "<br>";
echo 10 <=> 10; // 0 (because both are equal)


$t = date("H");
echo "<p>The hour (of the server) is " . $t;
echo ", and will give the following message :< /p>";

if ($t < "10") {
    echo "Have a good morning!";
} elseif ($t < "20") {
    echo "Have a good day!";
} else {
    echo "Have a good night!";
}

function customFont($font, $size=1.5)
{
    echo "<p style=\"font-family: $font; font-size: {$size}em; \">Hello, world !< /p>";
}

// Calling function
customFont("Arial", 2);
customFont("Times", 3);
customFont("Courier");

function divideNumbers($dividend, $divisor) {
    $dividing = $dividend / $divisor;
    $add = $dividend + $divisor;
    $Multiply = $dividend * $divisor;
    $X = array($dividend, $divisor, $dividing, $add, $Multiply);
    return $X;
}

List($dividend, $divisor, $dividing, $add, $Multiply) = divideNumbers(10,2);
echo $dividing . "<br>";
echo $Multiply . "<br>";
echo $divisor . "<br>";
echo $add . "<br>";
echo $dividend . "<br>";

?>