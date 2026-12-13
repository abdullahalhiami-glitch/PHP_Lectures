<?php 

echo ("hello")."<br>";
echo "world !!"; 

echo "<div style='color:#F00;'>hello world !!</div>"; //  

echo '<div style="color:#F00;">hello world !!</div>'; //  

echo "hello"." world !!" ."<br>";

//   3: التعليقات في PHP
// تعليق أحادي السطر يبدأ بشرطتين مائلتين (//)
# تعليق أحادي السطر آخر يبدأ بعلامة المربع (#)
/* تعليق متعدد الأسطر يبدأ بـ /* وينتهي بـ */ 
/* بداية تعليق متعدد الأسطر
    سطر فارغ داخل التعليق
    سطر فارغ داخل التعليق
    سطر فارغ داخل التعليق
    سطر فارغ داخل التعليق
*/ 

// ا المتغيرات (Variables)

$var2 = 10;
$var3 = 10.23;
$var4 = null; 
$var5 = false; 
$var6 = "Mahmoud"; 
$var7 = 'aymen'; 
$var1 = $var7; 
$_ = $var6.$var2; 
$_20 = $var1.$var3;
echo $var1.$var2.$var3.$var4.$var5.$var6.$var7.$_.$_20."<br>"; 


//  العمليات الحسابية

$var1 = 10; 
$var2 = 20.23; 
$var3 = $var1*$var2;
$var4 = $var1/$var2; 
$var5 = $var1%$var2; 

echo '$var1+$var2 = '.($var1+$var2).'<br>'; 
echo "$var1+$var2 = ".($var1+$var2)."<br>"; 
echo $var3.'<br>'.$var4."<br>".$var5."<br>"; 

//   6: أنواع البيانات والتحويل

$var1 = 30; 
$var2 = '10user1'; 
$var3 = 'a120'; 
$var4 = true;
$var5 = false; 
$var6 = null; 
$var7 = '20a60'; 
$var8 = '20.13hhr60.12';

// echo "$var1+$var2 = ".($var1+$var2).'<br>'; //error
// echo "$var1+$var3 = ".($var1+$var3).'<br>'; // error
echo "$var1+$var4 = ".($var1+$var4).'<br>'; // 30+1
echo "$var1+$var5 = ".($var1+$var5).'<br>'; // 30+0
echo "$var1+$var6 = ".($var1+$var6).'<br>'.'<hr>'; // 30+0
// echo "$var1+$var7 = ".($var1+$var7).'<br>'; // بسحسب الناتج ولكن سيضهر خطا بان العملية خاطئه 

//   11: دمج PHP مع HTML (الطريقة الأولى)
echo "<br>"."<hr>";


$var1 = 'value1'; 
$var2 = 'value2';
 ?> 

 <!DOCTYPE HTML>
 <html dir="rtl"> 
    <head> 
     <link rel="stylesheet" type="text/css" href="style.css"/>
     <meta charset="utf-8"> 
     </head> 
     <body> 
         <div style="color:#F00;"> 
              <?php echo $var1; ?> 
         </div> 
         <div style="color:#00F; font-size:28px;"> 
             <?php echo $var2; ?>
       </div> 
     </body> 
 </html>




 <?php
 echo "<br>"."<hr>";
 ?>

 <?php
// طريقة اخرى
$var1 = 'value1'; 
$var2 = 'value2'; 
echo '  
<!DOCTYPE HTML>  
<html dir="rtl">  
    <head> 
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <meta charset="utf-8">
    <title> </title> 
    </head>
    <body>
         <div style="color:#F00;"> 
              '.$var1.'
         </div> 
         <div style="color:#00F; font-size:28px;"> 
              '.$var2.' 
         </div> 
    </body> 
</html>'."<br>"."<hr>"; 

//  : الثوابت (Constants)

const CCC = "user1"; 
const AAA = 'user1'; 
define("BBB","user2"); 
// echo '<style>body
// { color: #b27b7b; }
// </style>' . AAA . BBB;

echo '<span style="color:#F00;">' . AAA . BBB. '</span><br>';
  


if(true)


if(true) 
{ 

} 
echo  '<hr>';
?>
<!-- ================================ -->

<?php
$id = "101";
$name = "أحمد محمد";
$course = "تطوير الويب";
$grade = "95%";
?>
<html  dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جدول الطلاب</title>
    <style>
        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f4f6f8;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>الرقم الجامعي</th>
                <th>اسم الطالب</th>
                <th>المقرر</th>
                <th>الدرجة</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $course; ?></td>
                <td><?php echo $grade; ?></td>
            </tr>
            <tr>
                <?php echo "<td>".$id."</td>"?>
                <?php echo "<td>".$name."</td>"?>
                <?php echo "<td>".$course."</td>"?>
                <?php echo "<td>".$grade."</td>"?>
            </tr>
            <tr>
                <td>102</td>
                <td>صبيح محمد</td>
                <td>قواعد البيانات</td>
                <td>88%</td>
            </tr>
            <tr>
                <td>103</td>
                <td>خالد حسن</td>
                <td>هندسة البرمجيات</td>
                <td>91%</td>
            </tr>
            <tr>
                <td>104</td>
                <td>ريم سالم</td>
                <td>شبكات الحاسوب</td>
                <td>84%</td>
            </tr>
        </tbody>
    </table>
</body>
</html>

