<?php
$arr = array(5, "blue", false);
$arr1 = ["yellow", 25, true];
$arr[4] = "orange";
$var1 = $arr[4];
echo $var1;
echo "<br>";
/* Copy Array */
$arr2 = $arr;
array_pop($arr2);
print_r($arr2);
echo "<br>";
array_push($arr2, "sky", 9);
print_r($arr2);
echo "<br>";
array_shift($arr2);
print_r($arr2);

echo "<br>";
array_unshift($arr2, "first", "second");
echo "<br> Unshift : ";
print_r($arr2);
echo "<br>";
/* Sorting */
$arr5 = [9, 15, 27, 3, 18, 21, 6];
sort($arr5);
echo "<br> Sort : ";
print_r($arr5);
rsort($arr5);
echo "<br> Reverse Sort : ";
print_r($arr5);
/* Slice */
$arr3 = array_slice($arr2, 2, 4);
echo "<br> Original : <br>";
print_r($arr2);
echo "<br>";
echo "<br> Slice : ";
print_r($arr3);
echo "<br>";
/* Merge */
$mer_arr = array_merge($arr3, $arr);
echo "<br> Merge Array : ";
print_r($mer_arr);
/* Search */
$var3 = array_search("sky", $arr2);
echo "<br> Search Index : ";
echo $var3;
/* Array to String */
$str = implode(" , ", $arr3);
echo "<br> Array to String : ";
var_dump($str);
/* String to Array */
$ex_arr = explode(",", $str);
echo "<br> Explode : ";
print_r($ex_arr);
/* Unique Values */
$arr = [2, 4, 2, 6, 4, 8, 2, 10, 6];
$arr_uni = array_unique($arr);

echo "<br> Unique Array : ";
print_r($arr_uni);
?>