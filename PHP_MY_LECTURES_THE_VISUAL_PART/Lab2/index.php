<?php

$name = "Abdullah Mohammed Abdullah Al-Hiami";

var_dump($name);

$txt1="Akre City";
$txt2="1234";
echo "$name", "$txt2" . "<br>";
echo "$name" . "$txt2" . "<br>";
echo "Welcome, " . "$name" . "<br>";
echo "Welcome, {$name}man!" . "<br>";
echo 'Welcome, ' . $name . "<br>";

echo "Value: $name, Type: " . gettype($name). "<br>" ;

echo "strlen:$name: " . strlen($name). "<br>";
echo 'strlen:$name:'  . strlen($name). "<br>";

echo str_word_count($name). "<br>";
echo 'str_word_count: ' . str_word_count($name). "<br>";
echo 'str_word_count: ' . strtoupper($name). "<br>";
echo 'str_word_count: ' . strtolower($name). "<br>";
echo 'str_word_count: ' . ucfirst($name). "<br>";
echo 'str_word_count: ' . ucwords($name). "<br>";
echo 'str_word_count: ' . strrev($name). "<br>";
echo 'str_word_count: ' . strpos($name, "Al-Hiami"). "<br>";
echo 'str_word_count: ' . str_replace("Mohammed", "Ahmed", $name). "<br>";
print_r(explode(" ", $name));
echo implode("-", ["Ali","loves","PHP"]);





?>