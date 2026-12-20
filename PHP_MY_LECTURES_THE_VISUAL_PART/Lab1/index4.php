<?php

    // the function can't access the $x because it's global
    // $x1 = 10; // global scope
    // function myTest() {
    // echo "<p>Variable x inside function is:$x1</p>";
    // }
    // myTest();
    // echo "<p>Variable x outside function is: $x1</p>";

    // the solution 1 
    // use the local variable
    // function myTest() {
    // $x1 = 5; // local scope
    // echo "<p>Variable x inside function is: $x1</p>";
    // }
    // myTest();
    // echo "<p>Variable x outside function is: $x1</p>";

    // $x = 5;
    // $y = 10;

    // the solution 2 
    // // you can access the global by using the keyword global
    // function myTest1() {
    //     global $x, $y; 
    //     $y = $x + $y; }
    // myTest1();
    // echo $y; 

    // the solution 3
    // $x = 5;
    // $y = 10;
    // function myTest() {
    // $GLOBALS['y'] = $GLOBALS['x'] + $GLOBALS['y'];}
    // myTest();
    // echo $y;

    // Ex: we want the variable not to be destoryed but we want it to 
    function myTest() {
    static $x = 0;
    echo $x . "<br>";
    $x++;}
    myTest();
    myTest();
    myTest();
?>

