<?php

$str = 'one, two, three, four';
// zero limit
print_r(explode(',',$str,0));
print "<br>";
// positive limit
print_r(explode(',',$str,2));
print "<br>";
$string = 'this is a sting';
$array = explode(' ', $string);
print_r($array);
print "<br>";
print "<br>";


$arr = array('Hello', 'World!','Beautiful', 'Day!');
echo implode(" ",$arr)."<br>";
echo implode("+",$arr)."<br>";
echo implode("-",$arr)."<br>";
echo implode("X",$arr);

$people = array("Peter", "Joe", "Glenn", "Cleveland");

if (in_array("Glenn", $people, TRUE))
{
    echo "Match found";
}
else
{
    echo "Match not found";
}


?>

<html>
<body>
<?php
$cars = array("Volvo", "BMW", "Toyota");
sort($cars);
$clength = count($cars);
for($x = 0; $x < $clength; $x++) {
echo $cars[$x];
echo "<br>";
}

?>
</body>
</html>

