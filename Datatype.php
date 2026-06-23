<?php
$fname = 'aadhi\'thya';
$lname = 'sada ';
?>
<h1><?php echo $lname; ?></h1>
<?php
$fname = 'aadhi\'thya';
$lname = 'sada ';
$degree = "MSc";
echo $fname . "<br>";
echo $lname . "<br>";
echo $degree . "<br>";
$age = 23; // int
$price = 67.54; // float
$bool = true; // boolean
$e = NULL;
$arr = array("putta", 23); // array
print_r($arr);
echo "<br><input type='text' />";
var_dump($age);
var_dump($lname);
var_dump($price);
var_dump($bool);
/* Class Example */

class Per {
public $col = "68";
public function printthis()
{
return "hai " . $this->col;
}
}
$obj = new Per();
var_dump($obj);
/* calling method */
echo "<br>" . $obj->printthis();
/* printf example */
printf("<br>this is %s hello", $fname);
?>