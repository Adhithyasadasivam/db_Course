<?php
echo "<br> Numeric (Indexed) Array: <br>";
$arr = array(10, "blue", false);
$arr1 = ["yellow", 55, true];
$arr[4] = "purple"; // adding new index
echo $arr[4];
echo "<br> Multi Dimensional Array: <br>";
$multi_arr = [
[2, 4, 6],
[8, 10, 12]
];
echo $multi_arr[1][2]; // 12
echo "<br> Associative Array: <br>";
$ac_arr = [
"x" => "Lion",
"y" => "Tiger",
"z" => "Elephant"
];
echo $ac_arr["y"];
echo "<br> Multi Dimensional Associative Array: <br>";
$macc_arr = [
"p" => "Rose",
"q" => "Lily",
"r" => [
"s" => "Lotus",
"t" => [
"u" => "Jasmine"
]
]
];
echo $macc_arr["r"]["t"]["u"];
echo "<br>";

echo $macc_arr["r"]["s"];
echo "<br> Mixed Array <br>";
$mixed_arr = [
"a" => "Red",
"b" => "Green",
"c" => ["Blue", "Orange", "White", "Black"]
];
echo $mixed_arr["c"][2];