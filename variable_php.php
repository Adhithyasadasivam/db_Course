<?php
// int var=50; java statically typed language

$Nor = 56;
$fname = 45.6;
$_var1 = 45;   // dynamically typed language

/*
$_var2;  error
$var3;
$var4;
$var_1 = 0;
*/

session_start();

$id = $_SESSION["id"];
echo $id;echo"<br>";

echo($Nor);
?>