<?php
/* for loop */
for ($i = 0; $i < 10; $i++) {
echo $i . "<br>";
}
/* while loop */
$i = 0;
while ($i < 10) {
echo $i . "<br>";
$i++;
}
/* do while loop */
$i = 0;
do {
echo $i . "<br>";
$i++;
} while ($i < 3);
/* foreach loop */
$arr = array("Putta", 45);
foreach ($arr as $val) {
echo $val . "<br>";
}
?>
