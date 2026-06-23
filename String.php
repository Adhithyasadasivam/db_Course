<?php
echo "Array to String";
echo "<br>";
$arr = array('Crow', 'Eagle', 'Parrot', 'Peacock');
print_r($arr);
echo "<br>";
$var1 = join(" - ", $arr);
var_dump($var1);
echo "<br> Substr <br>";
echo substr("Programming World", 3, 5);
echo "<br> Substr Replace <br>";
echo substr_replace("Welcome", "PHP", 3);
echo "<br>";
$str = "Hello Developer!";
echo trim($str, "Hed!");
echo "<br> Strlen <br>";
echo strlen("Programming");
echo "<br> Str Repeat <br>";
echo str_repeat("Code ", 5);
echo "<br>";
$str = "Hello World";
echo "<br> Str Pad <br>";
echo str_pad($str, 20, "*");
echo "<br> Str Replace <br>";
echo str_replace("Hello", "Hi", "Hello World!");
echo "<br>";
/* Array to String Implode */
echo "Array to String Implode <br>";
$arr = array('Kingfisher', 'Owl', 'Pigeon', 'Sparrow');
print_r($arr);
echo "<br>";
$var1 = implode(" / ", $arr);
var_dump($var1);
echo "<br>";
?>