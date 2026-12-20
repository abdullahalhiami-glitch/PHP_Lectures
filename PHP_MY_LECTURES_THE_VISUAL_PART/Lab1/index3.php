<?php

    $var1;
    $var2 = 10;
    $var3 = 10.23;
    $var4 = null;
    $var5 = false;
    $var6 = "Mahmoud";
    $var7 = 'Mostafa';
    $var1 = $var7;
    $_ = $var6.$var2;
    $_20 = $var1.$var3;

    echo $var1. "<br>" . $var2 . "<br>". $var3 . "<br>". $var4 . "<br>" . $var5. "<br>" . $var6. "<br>",$var7. "<br>" .$_ . "<br>".$_20 . "<br>";

    $txt1 = "Learn PHP";
    $txt2 = "Ibb Universtiy";
    $x = 5;
    $y = 4;

    echo "<h2>" . $txt1 . "</h2>";
    echo "Study PHP at " . $txt2 . "<br>";
    echo $x + $y;

    // it converts it ot float
// $x = 1;
// $y = 1.1;
// echo $x + $y;

    $studentName = "Mona";
    $studentAge = 21;
    $studentGPA = 3.75;
    // if it's false it will not print it if it's true it will print 1
    // $isGraduated = false;
    $isGraduated = true;

    echo "Name: $studentName<br>";
    echo "Age: $studentAge<br>";
    echo "GPA: $studentGPA<br>";
    echo "Graduated: $isGraduated";
?>

