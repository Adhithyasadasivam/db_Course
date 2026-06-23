<?php
/* Call by Value */
function add($a)
{
return $a += $a;
}
echo add(30);
echo "<br>";
function sum($a)
{

return $a += $a;
}
$a = 30;
echo "<br> First sum: " . sum($a);
echo "<br>";
/* Default Value */
function sum1($a, $b = 40)
{
return $a += $b;
}
$a = 30;
echo "<br> First sum: " . sum1($a, 50);
echo "<br>";
echo "<br> Second sum: " . sum1($a);
echo "<br>";
/* Variable Length Arguments */
function sum2(...$a)
{
$total = 0;
foreach ($a as $value) {
$total += $value;
}
return $total;
}
echo "<br> First sum: " . sum2(2, 4, 10, 6, 8);
echo "<br>";
echo "<br> Second sum: " . sum2(5, 5);
echo "<br>";

/* Call by Value Example */
function calbyval($a) // call by value
{
$b = 20;
return $b += $a;
}
$a = 35;
echo "<br> Call by value sum: " . calbyval($a);
echo "<br> a value: " . $a;
echo "<br>";
/* Call by Reference Example */
function calbyre(&$a) // call by reference
{
$b = 20;
return $a += $b; // a = a + b
}
$a = 35;
echo "<br> Call by reference sum: " . calbyre($a);
echo "<br> a value: " . $a;
echo "<br>";
?>