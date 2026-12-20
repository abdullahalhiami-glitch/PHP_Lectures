<?php

    $var1 = 0;
    $var2 = 0;
    $var3 = 0;
    $var4 = 0;

    echo '++$var1 = '.(++$var1);
    echo '<br>';
    echo '$var1 = '.$var1;
    echo '<br>';
    echo '$var2++ = '.$var2++;
    echo '<br>';
    echo '$var2 = '.$var2;
    echo '<br>';
    echo '--$var3 = '.--$var3;
    echo '<br>';
    echo '$var3 = '.$var3;
    echo '<br>';
    echo '$var4-- = '.$var4--;
    echo '<br>';
    echo '$var4 = '.$var4;

    $var1 = 10;
    $var2 = 10;
    $var3 = 10;
    $var4 = 10;
    $var5 = 10;
    $var6 = 10;
    $var1 += 10;
    $var2 -= 10;
    $var3 *= 10;
    $var4 /= 10;

    $var5 %= 10;
    $var6 .= 10;
    echo $var1.'<br>'.$var2.'<br>'.$var3.'<br>'.$var4.'<br>'.$var5.'<br>'.$var6.'<br>';
?>