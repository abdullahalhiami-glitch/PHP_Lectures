<?php

// // 1
// $myArr[] = 10; //key = 0 , value = 10
// $myArr[] = 12.16; //key = 1 , value = 12.16
// $myArr[] = true; //key = 2 , value = true
// $myArr[] = "username"; //key = 3 , value = "username"
// $myArr[] = 'password'; //key = 4 , value = 'password'
// for($i = 0; $i < 5; $i++)
// {
// echo '<h3>'.$myArr[$i].'</h3>';
// }

// // 2
// $myArr[0] = 10;
// $myArr[1] = 12.16;
// $myArr[2] = true;
// $myArr[3] = "username";
// $myArr[4] = 'password';
// for($i = 0; $i < 5; $i++)
// {
// echo "<h3>{$myArr[$i]}</h3>";
// }

// // 3
// $myArr = array(10, 12.16, true, "username", 'password');
// for($i = 0; $i < 5; $i++)
// {
// echo "<h3>{$myArr[$i]}</h3>";
// }

// // 4
// $myArr = array(10, 12.16, true, "username", 'password');
// for($i = 0; $i < count($myArr); $i++)
// {
// echo "<h3>{$myArr[$i]}</h3>";
// }


// // 5
// $myArr[0][] = "username";
// $myArr[0][] = "password";
// $myArr[0][] = 10;
// $myArr[1][] = 12;
// $myArr[1][] = 45.99;
// $myArr[1][] = true;
// $myArr[1][] = "Abdullah";
// for($i = 0; $i < count($myArr); $i++)
// {
//     for($j = 0; $j < count($myArr[$i]); $j++)
//     {
//         echo "<h3>{$myArr[$i][$j]}</h3>";
//     }
// }

// // 6
// $myArr = array(
//     array('username', "password", 10),
//     array(12, 45.99, true)
// );
// for($i = 0; $i < count($myArr); $i++)
// {
//     for($j = 0; $j < count($myArr[$i]); $j++)
//     {
//         echo "<h3>{$myArr[$i][$j]}</h3>";
//     }
// }

// // 7
// $myArr['name'] = 'name ';
// $myArr['age'] = 30;
// $myArr['city'] = ' city ';
// $myArr['phone']= 125668522;
// echo $myArr['name'].$myArr['age'].$myArr['city'].$myArr['phone'];

// // 8
// $myArr['name'] = 'username 1';
// $myArr[] = "username 2";
// $myArr['age'] = 30;
// $myArr[] = 40;
// $myArr['city'] = 'luxor';
// $myArr[] = 'Cairo';
// $myArr['phone']= 125668522;
// $myArr[] = 124559587;
// echo var_export($myArr);

// // 9
// $myArr = array('name' => 'username 1', 'city' => 'luxor', 'phone'=> 125668522);
// echo var_export($myArr) . "<br>";
// print_r($myArr) ;
// echo "<br>";
// var_dump($myArr) . "<br>";

// // 10
// $myArr = array('name' => 'username 1', 'city' => 'luxor', 'phone' => 125668522);

// foreach($myArr as $value)
// {
//     echo "<h3>$value</h3>";
// }
// foreach($myArr as $key=>$value)
// {
//     echo "<h3>$key : $value</h3>";
// }

// // 11
// $age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
// foreach($age as $x => $x_value) {
//     echo "Key=" . $x .", Value=" . $x_value;
//     echo "<br>";
// }

// // 12
// $myArr = array('name' => 'username 1', 'username 2', 'city' => 'luxor','Ibb','Sana', 'phone' => 125668522, 'Ciro', 125885465);
// foreach($myArr as $key => $value)
// {
//     echo "<h3>$key : $value</h3>";
// }

// // 13
// $colors = ['red' => '#ff000','green' => '#00ff00', 'blue' => '#0000ff',];
// $colors = ['black' => '#000000'] + $colors;
// print_r($colors)

// // 14
// $cars = array (
// array("Volvo", 22,18),
// array("BMW", 15,13),
// array("Saab",5,2),
// array("Land Rover", 17,15)
// );

// echo $cars[0][0].": In stock: ".$cars[0][1].", sold: ".$cars[0][2]." .< br>";
// echo $cars[1][0].": In stock: ".$cars[1][1].", sold: ".$cars[1][2]." .< br>";
// echo $cars [2][0].": In stock: ".$cars[2][1].", sold: ".$cars[2][2]." .< br>";
// echo $cars [3][0].": In stock: ".$cars[3][1].", sold: ".$cars[3][2]." .< br>";

// // 15
// $marks = array(
//     "mohammad" => array( "physics" =>35, "maths" => 30, "chemistry" => 39 ),
//     "ali" =>array( "physics" => 30, "maths" => 32, "chemistry" => 29),
//     "ammar" => array( "physics" =>31, "maths" => 22, "chemistry" => 39 )
// );


// echo "Marks for mohammad: <br>";
// echo "physics: " . $marks['mohammad']['physics'] . "<br>";
// echo "maths: " . $marks['mohammad']['maths']. "<br>";
// echo "chemistry: " . $marks['mohammad']['chemistry']. "<br>";
// echo "Sum of Marks for mohammad: ";
// echo $marks['mohammad']['physics'] + $marks['mohammad']['maths'] + $marks['mohammad']['chemistry']."<br>";

// echo "Average of Marks for mohammad: ";
// echo $marks['mohammad']['physics'] + $marks['mohammad']['maths'] + $marks['mohammad']['chemistry'] / 3 ."<br>";

// echo "<hr size=5 color=red>";

// // 16
// $cars = array(
// array("Volvo", 22,18),
// array("BMW", 15,13),
// array("Land Rover", 17, 15)
// );
// for ($row = 0; $row < 3; $row++) {
//     echo "<p><b>Row number $row</b></p>";
//     echo "<ul>";
//         for ($col = 0; $col < 3; $col++) {
//             echo "<li>".$cars[$row][$col]."</li>";
//         }
//         echo "</ul>";
// }


// // 17
// $tasks = [
// ['Learn PHP programming', 2],
// ['Practice PHP', 2],
// ['Work', 8],
// ['Do exercise', 1],
// ];
// $tasks[] = ['Build something matter in PHP', 2];
// print_r($tasks );

// // 18
// $tasks = [
// ['Learn PHP programming', 2],
// ['Practice PHP', 2],
// ['Work', 8],
// ['Do exercise', 1],
// ];
// $tasks[] = ['Build something matter in PHP', 2];
// unset($tasks[2]);
// print_r($tasks );

// // 19
// $tasks = [
// ['Learn PHP programming', 2],
// ['Practice PHP', 2],
// ['Work', 8],
// ['Do exercise', 1],
// ];
// $tasks[] = ['Build something matter in PHP', 2];
// array_splice($tasks, 2, 1);
// print_r($tasks );

// // 20
// $tasks = [
// ['Learn PHP programming', 2],
// ['Practice PHP', 2],
// ['Work', 8],
// ['Do excercise', 1],
// ];

// usort($tasks, function ($a, $b) {
// return $a[1] <=> $b[1];
// });
// print_r($tasks);

// // 21
// $tasks = [
// ['Learn PHP programming', 2],
// ['Practice PHP', 2],
// ['Work', 8],
// ['Do excercise', 1],
// ];

// usort($tasks, function ($a, $b) {
//     if ($a[1] === $b[1]) {
//         return strcmp($a[0], $b[0]); }
//     else
//         return $a[1] <=> $b[1];
// });
// print_r($tasks);

$names = ['Alex', 'Peter', 'John'];
usort($names, fn($x, $y) => strlen($x) <=> strlen($y));
print_r($names);

?>