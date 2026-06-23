<?php
include "db.php";

$sql = "select * from mark";
$result = mysqli_query($conn, $sql);

$display = [];

while($row = mysqli_fetch_assoc($result)){
    $display[] = $row;
}

$file = fopen("db_newbackup.csv","x");
foreach($display as $val){
    fputcsv($file,$val);
}

$file = fopen("db_backups.csv","a");
foreach($display as $val){
    fputcsv($file,$val);
}

// echo "<pre>";
// print_r($display);
// echo "</pre>";
// die();

if(file_exists("db_back-up.csv")){
    $file = fopen("db_backups.csv","a");
    foreach($display as $val){
        fputcsv($file,$val);
    }
}
else{
    if(($file = fopen("db_bups.csv","x")) !== false){
        foreach($display as $val){
            fputcsv($file,$val);
        }
    }
}
?>