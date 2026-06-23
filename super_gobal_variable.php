<?php
echo $_SERVER["PATH"];echo"<br>";
print_r($_SERVER);
session_start();
$_SESSION["id"]= 23;
echo $_SESSION["id"];

unset($_SESSION["id"]);
echo $_SESSION["id"];
header("location:form_validation.php?ids=23");
setcookie("fid","",time()+20,"/");
$cid=$_COOKIE["cid"];
echo($cid);

$a=70;
$b=10;
while($a==70)
    {
        echo $a;
        break;
    }

function add(){
global $a;

//$c=$GLOBALS["a"]+$GLOBALS["B"];
//echo $c;
echo $a;



}
echo $a;
add();

function sum(){
    echo $a;
}

sum();
?>