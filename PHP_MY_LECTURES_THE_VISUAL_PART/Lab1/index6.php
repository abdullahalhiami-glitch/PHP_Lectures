<?php 
    echo "(bool) = ".(bool)'' ."<br>";
    echo "(bool)0 = ".(bool)0 ."<br>";
    echo "(bool)'0' = ".(bool)'0' ."<br>";
    echo "(bool)12 = ".(bool)12 ."<br>";
    echo "(bool)-10 = ".(bool)-10 ."<br>";
    echo "(bool)'-100' = ".(bool)'-100' ."<br>";
    echo "(bool)12.12 = ".(bool)12.12 ."<br>";
    echo "(bool)-13.12 = ".(bool)-13.12 ."<br>";
    echo "(bool)12.12user1 = ".(bool)'12.12user1' ."<br>";
    echo "(bool)user112.12 = ".(bool)'user112.12' ."<br>";
    echo "(int)((bool)0) = ".(int)((bool)0) ."<br>";
?>