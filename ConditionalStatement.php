<?php
/* Simple if */
if (true) {
echo "TRUE";
echo "<br>";
}
/* if else */
$i = 60;
if ($i > 50) {
echo "Greater";
echo "<br>";
} else {
echo "Lesser";
echo "<br>";
}
/* if elseif else */
$j = 45;
if ($j < 50) {
echo "Lesser than 50";
echo "<br>";
} elseif ($j > 50) {
echo "Greater than 50";
echo "<br>";
} else {
echo "Equal to 50";
echo "<br>";
}
/* for with switch */
for ($i = 1; $i <= 4; $i++) {
switch ($i) {
case 1:
echo "ONE";

echo "<br>";
break;
case 2:
echo "TWO";
echo "<br>";
break;
case 3:
echo "THREE";
echo "<br>";
break;
default:
echo "DEFAULT";
echo "<br>";
}
break; // loop stops after first iteration
}
echo "Hello";
?>