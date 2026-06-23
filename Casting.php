<?php
$num = 30;
$flo = 26.76;
$bol = true;
$nu = NULL;
$fname = "aadhii";
/* int type casting examples */
$str = "56"; // int(30)
$str1 = "23 67"; // int(30)
$str2 = "23hi"; // int(23)
$str5 = "hi 23"; // int(0)
$str3 = "str"; // int(0)
$flo = 35.6;
$bool = false; // int(0)
$f = NULL; // int(0)
var_dump($str);
$str = (int)$str;
var_dump($str);
var_dump($str1);
$str1 = (int)$str1;
var_dump($str1);
var_dump($str2);
$str2 = (int)$str2;
var_dump($str2);
var_dump($str5);
$str5 = (int)$str5;
var_dump($str5);

var_dump($str3);
$str3 = (int)$str3;
var_dump($str3);
var_dump($flo);
$flo = (int)$flo;
var_dump($flo);
var_dump($bool);
$bool = (int)$bool;
var_dump($bool);
var_dump($f);
$f = (int)$f;
var_dump($f);
/* bool casting */
$flo = (bool)$flo;
echo "<br>";
var_dump($flo); // true unless 0, NULL, false or empty
/* string to array */
$fname = (array)$fname;
var_dump($fname);
echo "<br>";
print_r($fname);
?>