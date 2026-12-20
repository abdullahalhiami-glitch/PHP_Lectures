<?php

$data = array(1, 1., NULL, false, 'foo');

foreach ($data as $value) {
echo gettype($value), "<br>";

}

?>