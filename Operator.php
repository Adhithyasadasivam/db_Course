<?php
$i = 6;
$j = 3;
/* Power Operator */
echo ($i ** $j);
echo "<br> Assignment Operator <br>";

/* Assignment Operator */
$i += $j;
echo $i . "<br>";
$i -= $j;
echo $i . "<br>";
$i *= $j;
echo $i . "<br>";
$i /= $j;
echo $i . "<br>";
$i %= $j;
echo $i . "<br>";
echo "<br> Comparison Operator <br>";
/* Comparison Operator */
$i = 50;
$j = "50";
if ($i === $j) {
echo $i . " is equal <br>";
}
if ($i !== $j) {
echo $i . " TYPE NOT equal <br>";
} else {
echo $i . " datatype different <br>";
}
$a = 30;
$b = 40;
if ($a != $b) {
echo $a . " is not equal " . $b . "<br>";

}
echo $a <=> $b;
echo "<br> Increment / Decrement Operator <br>";
/* Increment / Decrement Operator */
$var = 60;
$var2 = "60";
echo $var--;
echo "<br> Logical Operators <br>";
/* Logical Operators */
if (($var <= $var2) && ($var == 59)) {
echo $var . " is equal <br>";
}
if (($var <= $var2) || ($var == 59)) {
echo $var . " is equal <br>";
}
if ($var == $var2) {
echo $var . " is equal <br>";
}
if (($var == $var2) || ($var <= 60)) {
echo $var . " is equal <br>";
}
echo "<br> Ternary & Null Operators <br>";
/* Ternary & Null */
$var4 = ($var === $var2) ? "is true" : "is false";
echo $var4 . "<br>";
$bn = null;

$res = $bn ?? 2; // if null return 2
$res = ($bn > 0) ? $bn : 2; // if 0 return 2
var_dump($res);
$re = 60 / $res;
echo "<br>" . $re;
?>